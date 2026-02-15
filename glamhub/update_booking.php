<?php
include 'connect.php';
$id=$_GET['id'];
$s=$_GET['s'];
mysqli_query($conn,"UPDATE appointments SET status='$s' WHERE id='$id'");
header("Location: admin_bookings.php");
?>
