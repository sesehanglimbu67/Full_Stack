<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false or $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, CourseTitle, MainImage FROM Courses WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        if (!empty($record['MainImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['MainImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Course — ScholarHub</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="container workspace" style="max-width: 550px; padding: 2rem 1rem; display: block;">
    <div style="display: flex; justify-content: flex-end; margin-bottom: 0.5rem;">
      <a href="logout.php">Logout</a>
    </div>
    <h2>Delete Course</h2>
    <?php if ($error): ?>
      <p style="color: #dc2626;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <p style="margin-top: 0.5rem;">Are you sure you want to delete <strong><?= htmlspecialchars($record['CourseTitle']) ?></strong>?</p>
    <form method="post" style="margin-top: 1.5rem; display: flex; gap: 1rem; align-items: center;">
      <button type="submit" class="btn btn-red" style="border: 0; cursor: pointer;">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
</body>
</html>