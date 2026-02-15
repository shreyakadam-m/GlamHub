<?php
include 'connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (name,email,password)
        VALUES ('$name','$email','$password')";

if (mysqli_query($conn, $sql)) {
    header("Location: login.php");
} else {
    echo "Error";
}
?>
