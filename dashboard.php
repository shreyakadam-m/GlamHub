<?php include 'auth.php'; ?>
<?php include 'navbar.php'; ?>

<div class="section">
<h1>Welcome <?php echo $_SESSION['user']; ?> 💖</h1>
<p>You can now book salon services & view prices.</p>

<a href="salon.php" class="btn">Book Salon</a>
</div>
