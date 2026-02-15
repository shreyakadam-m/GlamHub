<?php
$q=mysqli_query($conn,"SELECT * FROM appointments WHERE user_id='$uid'");
while($r=mysqli_fetch_assoc($q)){
echo "<div class='card'>
<b>Service:</b> {$r['service']}<br>
<b>Date:</b> {$r['appointment_date']}<br>
<b>Status:</b> {$r['status']}<br>
<b>Payment:</b> {$r['payment_status']}<br><br>";

if($r['payment_status']=='Unpaid' && $r['status']=='Approved'){
  echo "<a href='payment.php?id={$r['id']}' 
  style='color:#d4af37'>Pay Now</a>";
}
echo "</div>";
}
?>
