<?php
$conn = mysqli_connect("localhost","root","","glamhub");

if(!$conn){
  die("Database connection failed");
}
session_start();
?>
