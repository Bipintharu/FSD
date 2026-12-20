
<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$validLevels = ['Beginner', 'Intermediate', 'Advanced'];

if (!in_array($filter, $validLevels, true)) {
    $filter = '';
}

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare(
    'SELECT COUNT(*) FROM courses' . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, Description, Level,
DurationWeeks, MainImage
FROM courses'
. $whereSql
. ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Gyan Mela</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h1>Student Gyan Mela</h1>

<nav>
<a href="index.php">Home</a>
<a href="add.php">Add Course</a>
</nav>
</header>

<main>

<h2>Available Courses</h2>

<form method="get" action="index.php">

<input type="search" name="q"
placeholder="Search courses..."
value="<?= htmlspecialchars($search) ?>">

<select name="filter">

<option value="">All Levels</option>

<option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>
Beginner
</option>

<option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>
Intermediate
</option>

<option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>
Advanced
</option>

</select>

<button type="submit">Search</button>

<a href="index.php">Reset</a>

</form>

<p>Total Courses: <?= $totalRecords ?></p>

<section class="resource-grid">

<?php if (!$rows): ?>
<p>No courses found.</p>
<?php endif; ?>

<?php foreach ($rows as $row): ?>

<article class="card">

<?php if (!empty($row['MainImage'])): ?>
<img class="course-image"
src="uploads/<?= rawurlencode($row['MainImage']) ?>"
alt="<?= htmlspecialchars($row['CourseName']) ?>">
<?php endif; ?>

<h3><?= htmlspecialchars($row['CourseName']) ?></h3>

<p><?= htmlspecialchars($row['Description'] ?? '') ?></p>

<p>Level: <?= htmlspecialchars($row['Level'] ?? '') ?></p>

<p>Duration: <?= (int) $row['DurationWeeks'] ?> weeks</p>

<div class="actions">
<a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
<a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
</div>

</article>

<?php endforeach; ?>

</section>

<div class="pagination">

<?php
for ($i = 1; $i <= $totalPages; $i++) {

    $linkParams = ['page' => $i];

    if ($search !== '') {
        $linkParams['q'] = $search;
    }

    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }

    $url = 'index.php?' . http_build_query($linkParams);

    echo '<a href="' . htmlspecialchars($url) . '"';

    if ($page === $i) {
        echo ' class="active"';
    }

    echo '>' . $i . '</a> ';
}
?>

</div>

</main>

</body>
</html>
