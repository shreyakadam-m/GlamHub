<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); }
$id=$_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>
<style>
body{background:#0b0b0b;color:white;font-family:Poppins}
.box{
 width:360px;margin:120px auto;
 background:#111;padding:30px;border-radius:15px;
}
h2{color:#d4af37;text-align:center}
button{
 background:#d4af37;border:none;
 padding:12px;width:100%;
 border-radius:25px;font-weight:600;
}
select{width:100%;padding:10px;margin:15px 0;border-radius:10px}
</style>
</head>
<body>

<div class="box">
<h2>Payment</h2>
<p>Amount: <b>₹999</b></p>

<form method="post">
<select required>
  <option>UPI</option>
  <option>Credit Card</option>
  <option>Debit Card</option>
  <option>Net Banking</option>
</select>
<button name="pay">Pay Now</button>
</form>
</div>

<?php
include 'connect.php';
if(isset($_POST['pay'])){
  mysqli_query($conn,
  "UPDATE appointments SET payment_status='Paid' WHERE id='$id'");
  header("Location: payment_success.php");
}
?>
</body>
</html>
