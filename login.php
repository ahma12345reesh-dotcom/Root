<?php
session_start();
require "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email=? AND password=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss",$email,$password);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    $_SESSION['id'] = $user['id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    if($user['role'] == 'admin'){
        header("Location: ../admin-dashboard.php");
    }else{
        header("Location: ../student-dashboard.php");
    }

}else{
    echo "Wrong Email Or Password";
}
?>
