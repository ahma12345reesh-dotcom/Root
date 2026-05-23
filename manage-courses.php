<?php
require "php/db.php";
$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Courses</title>
<link rel="stylesheet" href="css/base.css">
</head>
<body>

<div class="container">

<div class="card">

<h2>Add Course</h2>

<form action="php/add_course.php" method="POST">

<input type="text" name="code" placeholder="Course Code">

<input type="text" name="title" placeholder="Title">

<textarea name="description" placeholder="Description"></textarea>

<input type="number" name="hours" placeholder="Credit Hours">

<input type="number" name="capacity" placeholder="Capacity">

<button type="submit">Add Course</button>

</form>

</div>

<div class="card">

<h2>All Courses</h2>

<table>

<tr>
<th>Code</th>
<th>Title</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['course_code']; ?></td>
<td><?php echo $row['title']; ?></td>
<td>
<a href="php/delete_course.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
