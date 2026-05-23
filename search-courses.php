<?php
require "php/db.php";

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM courses WHERE course_code LIKE ? OR title LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%" . $search . "%";
    $stmt->bind_param("ss",$like,$like);
    $stmt->execute();
    $result = $stmt->get_result();
}else{
    $result = $conn->query("SELECT * FROM courses");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Courses</title>
<link rel="stylesheet" href="css/base.css">
</head>
<body>

<div class="container">

<div class="card">

<h2>Search Courses</h2>

<form method="GET">

<input type="text" name="search" placeholder="Search">

<button type="submit">Search</button>

</form>

</div>

<div class="card">

<table>

<tr>
<th>Code</th>
<th>Title</th>
<th>Capacity</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['course_code']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['capacity']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
