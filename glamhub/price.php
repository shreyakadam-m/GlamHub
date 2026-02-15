<?php
$service = $_GET['service'] ?? "Service";

/* SERVICE PRICE LIST */
$prices = [
"Hair Cut" => "₹499",
"Hair Spa" => "₹999",
"Hair Coloring" => "₹1999",
"Facial" => "₹799",
"Cleanup" => "₹599",
"Waxing" => "₹899",
"Manicure" => "₹499",
"Pedicure" => "₹599",
"Bridal Makeup" => "₹4999",

"Lehenga" => "₹3999",
"Saree" => "₹1999",
"Anarkali" => "₹2499",
"Gowns" => "₹2999",
"Indo Western" => "₹2799",
"Jewelry" => "₹1499",
"Bags" => "₹1299",
"Belts" => "₹799",

"Cleanser" => "₹399",
"Serum" => "₹699",
"Moisturizer" => "₹499",
"Sunscreen" => "₹599",
"Night Cream" => "₹799",
"Face Mask" => "₹299"
];

$price = $prices[$service] ?? "₹999";
?>
<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="section">
<h1 class="section-title">Service Details</h1>

<div class="price-box">
<h2><?php echo $service; ?></h2>
<h1 class="gold">Price: <?php echo $price; ?></h1>

<a href="booking.php?service=<?php echo urlencode($service); ?>">
<button class="book-btn">Book Appointment</button>
</a>

</div>
</div>
