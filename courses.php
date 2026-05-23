<?php
require "php/db.php";

$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html>
<head>
<title>Courses</title>
<link rel="stylesheet" href="css/base.css">
</head>
<body>

<div class="container">

<div class="card">

<h2>Courses</h2>

<table>

<tr>
<th>Code</th>
<th>Title</th>
<th>Hours</th>
<th>Capacity</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['course_code']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['credit_hours']; ?></td>
<td><?php echo $row['capacity']; ?></td>
<td>
<a href="php/register_course.php?id=<?php echo $row['id']; ?>">Register</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
