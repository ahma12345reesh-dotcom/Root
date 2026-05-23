<?php
session_start();
require "db.php";

$course_id = $_GET['id'];
$student_id = $_SESSION['id'];

$sql = "DELETE FROM registrations WHERE student_id=? AND course_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii",$student_id,$course_id);
$stmt->execute();

header("Location: ../my-courses.php");
?>
