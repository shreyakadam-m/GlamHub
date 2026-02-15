<?php
include 'connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$date = $_POST['date'];
$time = $_POST['time'];

$sql = "INSERT INTO bookings(name,email,phone,service,booking_date,booking_time)
VALUES('$name','$email','$phone','$service','$date','$time')";

$conn->query($sql);

header("Location: success.php");
?>
