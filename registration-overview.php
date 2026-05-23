<?php
require "php/db.php";

$sql = "SELECT users.name,courses.title
FROM registrations
INNER JOIN users ON registrations.student_id = users.id
INNER JOIN courses ON registrations.course_id = courses.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Registration Overview</title>
<link rel="stylesheet" href="css/base.css">
</head>
<body>

<div class="container">

<div class="card">

<h2>Registration Overview</h2>

<table>

<tr>
<th>Student</th>
<th>Course</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['title']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
