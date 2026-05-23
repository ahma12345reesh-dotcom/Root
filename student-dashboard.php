<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="css/base.css">
</head>
<body>

<div class="nav">
<a href="courses.php">Courses</a>
<a href="my-courses.php">My Courses</a>
<a href="php/logout.php">Logout</a>
</div>

<div class="container">

<div class="card">
<h1>Welcome <?php echo $_SESSION['name']; ?></h1>
</div>

</div>

</body>
</html>
