<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$errors = [];
$code = '';
$title = '';
$description = '';
$level = 'Beginner';
$length = '';
$credits = '';

$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $length = trim($_POST['length'] ?? '');
    $credits = trim($_POST['credits'] ?? '');

    if ($code === '' || strlen($code) > 20) {
        $errors[] = 'Course code is required and must be 20 characters or fewer.';
    }
    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }
    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Secure image upload
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $imageInfo = getimagesize($file['tmp_name']);
            $mime = $imageInfo['mime'] ?? null;
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = $uploadDir . '/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Courses (CourseCode, CourseTitle, CourseDescription, CourseLevel, CourseLength, CourseCredits, MainImage)
                 VALUES (:code, :title, :description, :level, :length, :credits, :image)'
            );
            $stmt->execute([
                'code' => $code,
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'length' => $length,
                'credits' => $credits,
                'image' => $imageFile,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Course — ScholarHub</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <main class="container workspace" style="max-width: 650px; padding: 2rem 1rem; display: block;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
      <a href="index.php">&larr; Back to Courses</a>
      <a href="logout.php">Logout</a>
    </div>
    <h2 style="margin-top: 0.5rem;">Add New Course</h2>

    <?php if ($errors): ?>
      <ul class="errors" style="color: #dc2626; margin: 1rem 0; padding-left: 1.25rem;">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" style="display: grid; gap: 1rem; margin-top: 1rem;">
      <div>
        <label for="code">Course Code</label><br>
        <input type="text" id="code" name="code" value="<?= htmlspecialchars($code) ?>" style="width: 100%; padding: 0.5rem;">
      </div>

      <div>
        <label for="title">Title</label><br>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" style="width: 100%; padding: 0.5rem;">
      </div>

      <div>
        <label for="description">Description</label><br>
        <textarea id="description" name="description" rows="4" style="width: 100%; padding: 0.5rem;"><?= htmlspecialchars($description) ?></textarea>
      </div>

      <div>
        <label for="level">Level</label><br>
        <select id="level" name="level" style="width: 100%; padding: 0.5rem;">
          <?php foreach ($allowedLevels as $opt): ?>
            <option value="<?= htmlspecialchars($opt) ?>" <?= $level === $opt ? 'selected' : '' ?>>
              <?= htmlspecialchars($opt) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label for="length">Length (e.g., 4 weeks)</label><br>
        <input type="text" id="length" name="length" value="<?= htmlspecialchars($length) ?>" style="width: 100%; padding: 0.5rem;">
      </div>

      <div>
        <label for="credits">Credits (e.g., 3 Credits)</label><br>
        <input type="text" id="credits" name="credits" value="<?= htmlspecialchars($credits) ?>" style="width: 100%; padding: 0.5rem;">
      </div>

      <div>
        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp" style="width: 100%; padding: 0.5rem 0;">
      </div>

      <button type="submit" class="btn btn-white" style="background: #059669; color: #fff; border: 0; cursor: pointer;">Add Course</button>
    </form>
  </main>
</body>
</html>