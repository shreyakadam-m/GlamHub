<?php
include "config.php";
$result = mysqli_query($conn,"SELECT * FROM bookings ORDER BY id DESC");
?>

<h2>Salon Bookings</h2>
<table border="1" cellpadding="10">
<tr>
  <th>Name</th>
  <th>Email</th>
  <th>Service</th>
  <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
  <td><?= $row['name'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['service'] ?></td>
  <td><?= $row['booking_date'] ?></td>
</tr>
<?php } ?>
</table>
