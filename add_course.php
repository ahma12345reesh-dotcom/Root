<?php
require "db.php";

$code = $_POST['code'];
$title = $_POST['title'];
$description = $_POST['description'];
$hours = $_POST['hours'];
$capacity = $_POST['capacity'];

$sql = "INSERT INTO courses(course_code,title,description,credit_hours,capacity)
VALUES(?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssii",$code,$title,$description,$hours,$capacity);
$stmt->execute();

header("Location: ../manage-courses.php");
?>
