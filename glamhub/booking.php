<?php include 'connect.php'; ?>
<?php
$service = $_GET['service'] ?? "Service";
?>
<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="section">
<h1 class="section-title">Book Appointment</h1>

<form action="booking_process.php" method="POST" class="form-box">

<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone" required>

<input type="text" name="service" value="<?php echo $service; ?>" readonly>

<input type="date" name="date" required>
<input type="time" name="time" required>

<button type="submit">Confirm Booking</button>

</form>
</div>
