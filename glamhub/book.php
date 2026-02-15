<?php
include "config.php";

$name  = $_POST['name'];
$email = $_POST['email'];
$service = $_POST['service'];
$date  = $_POST['date'];

mysqli_query($conn,"INSERT INTO bookings(name,email,service,booking_date)
VALUES('$name','$email','$service','$date')");

echo "Booking Successful ❤️";
?>
