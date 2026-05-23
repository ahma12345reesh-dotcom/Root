<?php
session_start();
require "db.php";

$student_id = $_SESSION['id'];
$course_id = $_GET['id'];

$check = $conn->prepare("SELECT * FROM registrations WHERE student_id=? AND course_id=?");
$check->bind_param("ii",$student_id,$course_id);
$check->execute();

$result = $check->get_result();

if($result->num_rows > 0){
    echo "Already Registered";
    exit();
}

$count = $conn->prepare("SELECT * FROM registrations WHERE course_id=?");
$count->bind_param("i",$course_id);
$count->execute();

$count_result = $count->get_result();

$course = $conn->prepare("SELECT * FROM courses WHERE id=?");
$course->bind_param("i",$course_id);
$course->execute();

$course_data = $course->get_result()->fetch_assoc();

if($count_result->num_rows >= $course_data['capacity']){
    echo "Course Full";
    exit();
}

$pre = $conn->prepare("SELECT * FROM course_prerequisites WHERE course_id=?");
$pre->bind_param("i",$course_id);
$pre->execute();

$pre_result = $pre->get_result();

while($row = $pre_result->fetch_assoc()){

    $check_completed = $conn->prepare("SELECT * FROM completed_courses WHERE student_id=? AND course_id=?");
    $check_completed->bind_param("ii",$student_id,$row['prerequisite_course_id']);
    $check_completed->execute();

    $completed_result = $check_completed->get_result();

    if($completed_result->num_rows == 0){
        echo "Missing Prerequisite";
        exit();
    }
}

$insert = $conn->prepare("INSERT INTO registrations(student_id,course_id) VALUES(?,?)");
$insert->bind_param("ii",$student_id,$course_id);
$insert->execute();

header("Location: ../my-courses.php");
?>
