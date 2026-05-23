<?php
session_start();
require "php/db.php";

$id = $_SESSION['id'];

$sql = "SELECT courses.* FROM courses
INNER JOIN registrations
ON courses.id = registrations.course_id
WHERE registrations.student_id=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Courses</title>
<link rel="stylesheet" href="css/base.css">
</head>
<body>

<div class="container">

<div class="card">

<h2>My Courses</h2>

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
<a href="php/drop_course.php?id=<?php echo $row['id']; ?>">Drop</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
