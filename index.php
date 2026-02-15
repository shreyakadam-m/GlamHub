<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>GlamHub</title>
<link rel="stylesheet" href="style.css">
<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

</head>

<body>

<!-- HERO -->
<section class="hero">
  <div class="hero-content" data-aos="zoom-in">

      <h1>Beauty & Fashion Planner</h1>
      <p>Skincare • Outfits • Boutique • Salon Booking</p>
      <a href="salon.php" class="btn">Explore Services</a>
  </div>
</section>

<!-- ABOUT -->
<section class="section">
  <h2 class="section-title" data-aos="fade-down">
Why GlamHub?</h2>

  <div class="cards" data-aos="fade-up">


    <div class="card">
      <h3>💄 All-in-One Beauty Hub</h3>
      <p>Skincare, outfit planning, boutique shopping & salon booking — everything in one place.</p>
    </div>

    <div class="card">
      <h3>🛍 Smart Fashion Planning</h3>
      <p>Browse Indian outfits, accessories & trending styles easily.</p>
    </div>

    <div class="card">
      <h3>💇 Easy Salon Booking</h3>
      <p>Check prices and book appointments instantly.</p>
    </div>

  </div>
</section>

<!-- SERVICES -->
<section class="section">
  <h2 class="section-title">Explore GlamHub</h2>

  <div class="cards">

    <a href="skincare.php" class="card">
      <img src="https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?q=80&w=800&auto=format&fit=crop">
      <h3>Skincare</h3>
      <p>Personalized routines & products</p>
    </a>

   
    <a href="boutique.php" class="card">
      <img src="https://images.unsplash.com/photo-1593032465171-8b2c3b3c3d52?q=80&w=800&auto=format&fit=crop">
      <h3>Boutique</h3>
      <p>Designer wear & accessories</p>
    </a>

    <a href="salon.php" class="card">
      <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=800&auto=format&fit=crop">
      <h3>Salon</h3>
      <p>Luxury beauty services</p>
    </a>

  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section">
  <h2 class="section-title" >
How It Works</h2>

  <div class="cards">

    <div class="card">
      <h3>1️⃣ Browse Services</h3>
      <p>Select skincare, outfits, boutique or salon.</p>
    </div>

    <div class="card">
      <h3>2️⃣ Check Price</h3>
      <p>Click any card to view pricing.</p>
    </div>

    <div class="card">
      <h3>3️⃣ Book Appointment</h3>
      <p>Fill form & confirm your booking instantly.</p>
    </div>

  </div>
</section>
<!-- TESTIMONIALS -->
<section class="section">
  <div class="testimonial" >
What Our Users Say</h2>

  <div class="testimonial-container">

    <div class="testimonial" data-aos="flip-up">

      <p>"Booking salon appointments became sooo easy! Love this website 💖"</p>
      <h4>— Priya Sharma</h4>
    </div>

    <div class="testimonial" data-aos="flip-right">

      <p>"Perfect place to explore outfits and skincare in one site."</p>
      <h4>— Riya Patel</h4>
    </div>

<div class="testimonial" data-aos="flip-right">
      <p>"My college project inspiration + personal beauty planner 😍"</p>
      <h4>— Ananya Singh</h4>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="cta">
  <h2>Ready to Glow? ✨</h2>
  <p>Start your beauty journey with GlamHub today.</p>
  <a href="salon.php">Book Appointment</a>
</section>
<!-- FOOTER -->
<footer class="footer" data-aos="fade-up">
  <div class="footer-content">

    <div class="footer-col">
      <h3>GlamHub</h3>
      <p>Your beauty & fashion planner.</p>
    </div>

    <div class="footer-col">
      <h4>Quick Links</h4>
      <a href="index.php">Home</a>
      <a href="skincare.php">Skincare</a>
      <a href="outfits.php">Outfits</a>
      <a href="boutique.php">Boutique</a>
      <a href="salon.php">Salon</a>
    </div>

    <div class="footer-col">
      <h4>Contact</h4>
      <p>Email: glamhub@gmail.com</p>
      <p>Phone: +91 98765 43210</p>
      <p>Mumbai, India</p>
    </div>

  </div>

  <p class="copyright">
    © 2025 GlamHub | Project by Shreya Kadam (SYIT 5574)
  </p>
</footer>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1200,
    once: true
  });
</script>

</body>
</html>
