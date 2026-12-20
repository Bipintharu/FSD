
<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Level, DurationWeeks, MainImage
    FROM courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$title = $record['CourseName'];
$description = $record['Description'] ?? '';
$level = $record['Level'] ?? '';
$duration = $record['DurationWeeks'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Enter a course name under 150 characters.';
    }

    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Select a valid course level.';
    }

    if (filter_var($duration, FILTER_VALIDATE_INT) === false || (int) $duration < 1) {
        $errors[] = 'Enter a valid duration.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'Image must be smaller than 2 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG and WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'Image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                SET CourseName = :title,
                Description = :description,
                Level = :level,
                DurationWeeks = :duration,
                MainImage = COALESCE(:image, MainImage)
                WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => (int) $duration,
                'image' => $imageFile,
                'id' => $id
            ]);

            if ($imageFile !== null && !empty($record['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['MainImage']);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'Course could not be updated.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Course - Student Gyan Mela</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h1>Student Gyan Mela</h1>
<nav>
<a href="index.php">Home</a>
</nav>
</header>

<main>
<h2>Edit Course</h2>

<?php if ($errors): ?>
<ul class="errors">
<?php foreach ($errors as $error): ?>
<li><?= htmlspecialchars($error) ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<label for="title">Course Name</label>
<input type="text" id="title" name="title"
value="<?= htmlspecialchars($title) ?>" required>

<label for="description">Description</label>
<textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

<label for="level">Level</label>
<select id="level" name="level" required>
<option value="">Select Level</option>
<option value="Beginner" <?= $level === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
<option value="Intermediate" <?= $level === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
<option value="Advanced" <?= $level === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
</select>

<label for="duration">Duration in Weeks</label>
<input type="number" id="duration" name="duration"
min="1" value="<?= htmlspecialchars((string) $duration) ?>" required>

<?php if (!empty($record['MainImage'])): ?>
<p>Current Image:</p>
<img class="preview" src="uploads/<?= rawurlencode($record['MainImage']) ?>" alt="Current course image">
<?php endif; ?>

<label for="file">New Image (JPG, PNG or WEBP, maximum 2 MB)</label>
<input type="file" id="file" name="file"
accept="image/jpeg,image/png,image/webp">

<button type="submit">Save Changes</button>

</form>
</main>

</body>
</html>
