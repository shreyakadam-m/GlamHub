<?php
session_start();
?>
<link rel="stylesheet" href="style.css">

<div class="navbar">
  <div class="logo">GlamHub</div>

  <div class="nav-links">
  <a href="index.php">Home</a>
  <a href="skincare.php">Skincare</a>
  
  <a href="boutique.php">Boutique</a>
  <a href="salon.php">Salon</a>
  <a href="styles.php">Styles</a>

  <?php if(isset($_SESSION['user_id'])){ ?>
      <a href="logout.php">Logout</a>
  <?php } else { ?>
      <a href="login.php">Login</a>
  <?php } ?>
</div>

</div>
