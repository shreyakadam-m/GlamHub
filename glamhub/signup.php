<?php
include "config.php";

$name  = $_POST['name'];
$email = $_POST['email'];
$pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

// check user exists
$check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
if(mysqli_num_rows($check) > 0){
    echo "User already exists";
    exit;
}

mysqli_query($conn,"INSERT INTO users(name,email,password)
VALUES('$name','$email','$pass')");

header("Location: login.php?success=1");
?>
