<?php
include 'connect.php';

$email = $_POST['email'];
$newpass = password_hash($_POST['newpass'], PASSWORD_DEFAULT);

$check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
if(mysqli_num_rows($check)==1){
  mysqli_query($conn,"UPDATE users SET password='$newpass' WHERE email='$email'");
  echo "<script>alert('Password Updated');window.location='login.php'</script>";
}else{
  echo "<script>alert('Email not found');window.location='forgot_password.php'</script>";
}
?>
