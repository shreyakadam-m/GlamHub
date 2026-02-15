<?php
session_start();
include("connect.php");

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    $row = mysqli_fetch_assoc($q);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['admin'] = $row['username'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "❌ Invalid Admin Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login | GlamHub</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="dark-bg">

<div class="auth-container">
  <h2 class="auth-title">Admin Login 👑</h2>

  <form method="POST" class="auth-form">
    <input type="text" name="username" placeholder="Admin Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>

  <?php if($error): ?>
    <p class="auth-error"><?= $error ?></p>
  <?php endif; ?>
</div>

</body>
</html>
