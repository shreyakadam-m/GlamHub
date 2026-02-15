<?php
session_start();
include 'connect.php';
if($_SESSION['role']!='admin'){
  header("Location: login.php"); exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Bookings</title>
<style>
body{background:#0b0b0b;color:white;font-family:Poppins}
table{width:90%;margin:80px auto;border-collapse:collapse}
th,td{padding:15px;border-bottom:1px solid #333}
th{color:#d4af37}
a{color:#d4af37;text-decoration:none}
</style>
</head>
<body>

<h2 style="text-align:center;color:#d4af37">Appointment Requests</h2>

<table>
<tr>
  <th>User</th>
  <th>Service</th>
  <th>Date</th>
  <th>Status</th>
  <th>Action</th>
<th>Payment</th>

</tr>

<?php
$data=mysqli_query($conn,"SELECT a.*,u.name FROM appointments a JOIN users u ON a.user_id=u.id");
while($row=mysqli_fetch_assoc($data)){
echo "<tr>
<td>{$row['name']}</td>
<td>{$row['service']}</td>
<td>{$row['appointment_date']}</td>
<td>{$row['status']}</td>
<td>{$row['payment_status']}</td>

<td>
<a href='update_booking.php?id={$row['id']}&s=Approved'>Approve</a> |
<a href='update_booking.php?id={$row['id']}&s=Rejected'>Reject</a>
</td>
</tr>";
}
?>
</table>

</body>
</html>
