<?php
session_start();
include "config.php";

$email = $_POST['email'];
$pass  = $_POST['password'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($result);

if($user && password_verify($pass,$user['password'])){
    
    $_SESSION['user'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    header("Location: index.php");
}
else{
    echo "Invalid Email or Password";
}
?>
