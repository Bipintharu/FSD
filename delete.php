
<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, MainImage
    FROM courses WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM courses WHERE CourseID = :id'
        );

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
        $error = 'Course could not be deleted. It may have related resources.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Course</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h1>Student Gyan Mela</h1>
</header>

<main>
<h2>Delete Course</h2>

<?php if ($error): ?>
<p class="errors"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>Are you sure you want to delete
<strong><?= htmlspecialchars($record['CourseName']) ?></strong>?
</p>

<form method="post">
<button type="submit">Yes, Delete</button>
<a href="index.php">Cancel</a>
</form>

</main>

</body>
</html>
