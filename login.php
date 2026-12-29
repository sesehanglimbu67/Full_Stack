<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — ScholarHub</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="container workspace" style="max-width: 480px; padding: 2rem 1rem; display: block;">
    <a href="index.php">&larr; Back to Courses</a>
    <h2 style="margin-top: 0.5rem;">Login</h2>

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
      <button type="submit" class="btn btn-white" style="background: #059669; color: #fff; border: 0; cursor: pointer;">Login</button>
    </form>

    <p style="margin-top: 1rem; font-size: 0.9rem;">
      Need an account? <a href="register.php" style="color: #059669; font-weight: 700;">Register</a>
    </p>
  </main>
</body>
</html>