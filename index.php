
<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
[
"title" => "Web Development",
"description" => "Learn HTML, CSS and how to create websites.",
"image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80",
"alt" => "Laptop used for web development",
"category" => [
"Name" => "Programming",
"Level" => "Beginner",
"Length" => "6 weeks"
]
],
[
"title" => "Cybersecurity",
"description" => "Learn about online security and protecting information.",
"image" => "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80",
"alt" => "Cybersecurity digital lock",
"category" => [
"Name" => "Technology",
"Level" => "Intermediate",
"Length" => "8 weeks"
]
],
[
"title" => "Mathematics",
"description" => "Improve your mathematical knowledge and problem-solving skills.",
"image" => "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=600&q=80",
"alt" => "Mathematical equations",
"category" => [
"Name" => "Academic",
"Level" => "Beginner",
"Length" => "5 weeks"
]
],
[
"title" => "Python Programming",
"description" => "Start learning Python and write simple programs.",
"image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=600&q=80",
"alt" => "Programming code on a computer screen",
"category" => [
"Name" => "Programming",
"Level" => "Beginner",
"Length" => "1 week"
]
]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
<p>Learn new things every day</p>
<nav>
<a href="#home">Home</a>
<a href="#courses">Courses</a>
<a href="#beginner">Beginner Courses</a>
<a href="#resources">Resources</a>
<a href="#media">Media</a>
<a href="#about">About</a>
</nav>
</header>

<main>

<section id="home" class="welcome">
<h2>Welcome to Student Gyan Mela</h2>
<p>This website provides students with useful learning materials, tutorials, educational videos and resources to improve their knowledge.</p>
<a href="#courses" class="button">Explore Courses</a>
</section>

<section id="courses">
<h2>Popular Courses</h2>
<div class="course-container">
<?php foreach ($featuredCourses as $course): ?>
<article class="course">
<img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
<h3><?= htmlspecialchars($course["title"]) ?></h3>
<p><?= htmlspecialchars($course["description"]) ?></p>
<p>Category: <?= htmlspecialchars($course["category"]["Name"]) ?></p>
<p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
<p>Length: <?= htmlspecialchars($course["category"]["Length"]) ?></p>
</article>
<?php endforeach; ?>
</div>
</section>

<section id="beginner">
<h2>Beginner Courses</h2>
<div class="course-container">
<?php foreach ($beginnerCourses as $course): ?>
<article class="course">
<img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
<h3><?= htmlspecialchars($course["title"]) ?></h3>
<p><?= htmlspecialchars($course["description"]) ?></p>
<p>Category: <?= htmlspecialchars($course["category"]["Name"]) ?></p>
<p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
<p>Length: <?= htmlspecialchars($course["category"]["Length"]) ?></p>
</article>
<?php endforeach; ?>
</div>
</section>

<section>
<h2>Course at a glance</h2>
<ul>
<?php foreach ($courseSummaries as $summary): ?>
<li><?= htmlspecialchars($summary) ?></li>
<?php endforeach; ?>
</ul>
<p>Total study time: <?= $totalWeeks ?> weeks</p>
</section>

<section id="resources">
<h2>Study Resources</h2>
<div class="resource-container">
<article>
<h3>Programming Notes</h3>
<p>Useful notes for beginners learning programming.</p>
<a href="https://www.w3schools.com/" target="_blank">Visit Website</a>
</article>
<article>
<h3>Online Courses</h3>
<p>Free online courses for different subjects.</p>
<a href="https://www.coursera.org/" target="_blank">Visit Website</a>
</article>
<article>
<h3>Research Materials</h3>
<p>Find academic papers and research information.</p>
<a href="https://scholar.google.com/" target="_blank">Visit Website</a>
</article>
</div>
</section>

<section id="media">
<h2>Learning Multimedia</h2>
<div class="media-container">
<article>
<h3>Educational Video</h3>
<figure>
<video controls width="100%">
<source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
Your browser does not support video.
</video>
<figcaption>Sample educational video for students.</figcaption>
</figure>
</article>
<article>
<h3>Study Audio</h3>
<p>Listen to audio while studying or relaxing.</p>
<audio controls>
<source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
Your browser does not support audio.
</audio>
</article>
</div>
</section>

<aside>
<h2>Announcements</h2>
<ul>
<li>New study materials are available.</li>
<li>Prepare for upcoming examinations.</li>
<li>Join your study groups.</li>
</ul>
<h2>Study Tips</h2>
<ul>
<li>Study regularly.</li>
<li>Take short breaks.</li>
<li>Practice what you learn.</li>
<li>Stay organized.</li>
</ul>
</aside>

<section id="about">
<h2>About Us</h2>
<p>Student Gyan Mela is a simple educational website created to help students find useful learning resources in one place.</p>
</section>

</main>

<footer>
<p>Student Gyan Mela | Created for Web Development Workshop</p>
<p>&copy; 2026 All Rights Reserved</p>
</footer>

</body>
</html>
