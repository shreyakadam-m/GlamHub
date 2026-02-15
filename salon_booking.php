<?php include 'auth.php'; ?>
<?php include 'navbar.php'; ?>

<div class="form-box">
<h2>Book Appointment</h2>

<form action="booking_success.php" method="POST">
<input type="date" name="date" required>
<input type="time" name="time" required>
<button>Confirm Booking</button>
</form>
</div>
