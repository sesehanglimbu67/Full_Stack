<?php
require 'session_config.php';
require 'connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — ScholarHub</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="container workspace" style="max-width: 480px; padding: 2rem 1rem; display: block;">
    <a href="index.php">&larr; Back to Courses</a>
    <h2 style="margin-top: 0.5rem;">Register</h2>

    <?php if ($error): ?>
      <p style="color: #dc2626; margin: 1rem 0;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" style="display: grid; gap: 1rem; margin-top: 1rem;">
      <div>
        <input type="text" name="username" placeholder="Username" style="width: 100%; padding: 0.5rem;">
      </div>
      <div>
        <input type="password" name="password" placeholder="Password" style="width: 100%; padding: 0.5rem;">
      </div>
      <button type="submit" class="btn btn-white" style="background: #059669; color: #fff; border: 0; cursor: pointer;">Register</button>
    </form>

    <p style="margin-top: 1rem; font-size: 0.9rem;">
      Already have an account? <a href="login.php" style="color: #059669; font-weight: 700;">Login</a>
    </p>
  </main>
</body>
</html>