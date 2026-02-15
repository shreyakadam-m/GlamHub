<!DOCTYPE html>
<html>
<head>
<title>Forgot Password | GlamHub</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#0b0b0b;
  font-family:Poppins;
}
.box{
  background:#111;
  padding:35px;
  border-radius:18px;
  width:340px;
  color:white;
}
.box h2{color:#d4af37;text-align:center;}
input,button{
  width:100%;
  padding:12px;
  margin-top:15px;
  border:none;
  border-radius:10px;
}
button{
  background:#d4af37;
  font-weight:600;
}
</style>
</head>
<body>

<div class="box">
  <h2>Reset Password</h2>
  <form method="post" action="forgot_process.php">
    <input type="email" name="email" placeholder="Registered Email" required>
    <input type="password" name="newpass" placeholder="New Password" required>
    <button>Update Password</button>
  </form>
</div>

</body>
</html>
