<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | GlamHub</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#0b0b0b;
  color:white;
}
.sidebar{
  width:260px;
  height:100vh;
  background:#111;
  position:fixed;
  padding:30px 20px;
}
.sidebar h2{
  color:#d4af37;
  font-family:'Playfair Display';
}
.sidebar a{
  display:block;
  color:#ccc;
  text-decoration:none;
  margin:18px 0;
}
.sidebar a:hover{color:#d4af37;}

.main{
  margin-left:280px;
  padding:40px;
}
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:25px;
}
.card{
  background:#1a1a1a;
  padding:25px;
  border-radius:18px;
  box-shadow:0 10px 30px rgba(212,175,55,.25);
}
.card h3{color:#d4af37;}
</style>
</head>

<body>

<div class="sidebar">
  <h2>GlamHub Admin</h2>
  <a href="#">Dashboard</a>
  <a href="#">Users</a>
  <a href="#">Bookings</a>
  <a href="#">Services</a>
  <a href="logout.php">Logout</a>
</div>

<div class="main">
  <h1>Welcome Admin 👋</h1>

  <div class="cards">
    <div class="card">
      <h3>Total Users</h3>
      <p>120</p>
    </div>
    <div class="card">
      <h3>Appointments</h3>
      <p>45</p>
    </div>
    <div class="card">
      <h3>Salon Services</h3>
      <p>18</p>
    </div>
    <div class="card">
      <h3>Revenue</h3>
      <p>₹78,000</p>
    </div>
  </div>
</div>

</body>
</html>
