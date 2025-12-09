<?php
  include('contactForm.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <title>Contact</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/contactUs.css">
</head>
<body>

  <!-- Nav Section -->
<nav class="navbar navbar-expand-lg navbar-light custom-navbar">
  <div class="container-fluid">
    <a href="index.php">
      <img src="images/logo.png" style="width: 40px; height: 40px;" class="nav-img">
    </a>
    <a href="login.php" class="btn btn-danger">Login</a>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
  <h1>Contact Details</h1>
</div>

<div class="container mt-5">
<h3 class="text-center">Contact Us</h3>

<div class="row">

<div class="col-md-6">
  <div class="contact-info">
    
    <div class="card contact-card">
      <div class="card-header  text-white text-center">
        <h5>Address</h5>
      </div>
      <div class="card-body">
        <p class="card-text">123 FitZone Street, Kurunegala</p>
      </div>
    </div>

  
    <div class="card contact-card">
      <div class="card-header  text-white text-center">
        <h5>Phone</h5>
      </div>
      <div class="card-body">
        <p class="card-text">+94 123 456 789</p>
      </div>
    </div>

    
    <div class="card contact-card">
      <div class="card-header  text-white text-center">
        <h5>Email</h5>
      </div>
      <div class="card-body">
        <p class="card-text">info@fitzone.com</p>
      </div>
    </div>

    
    <div class="card contact-card">
      <div class="card-header text-white text-center">
        <h5>Operating Hours</h5>
      </div>
      <div class="card-body">
        <p class="card-text">Mon - Fri: 8:00 AM - 11:00 PM</p>
        <p class="card-text">Sat: 9:00 AM - 12:00 PM</p>
      </div>
    </div>
  </div>
</div>

<!-- Contact Form -->
<div class="col-md-6">
<div class="card contact-card">
<div class="card-header text-white text-center">
  <h5>Contact Form</h5>
</div>
<div class="card-body">
  <form action="contactForm.php" method="POST">
    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" class="form-control" id="name" name="name" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
      <label for="message" class="form-label">Message</label>
      <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
</div>
</div>

      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.819191437999!2d80.36501357562426!3d7.48520761123981!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae33a1f7879a5eb%3A0x6685624e150b9e35!2zSUNCVCDgtprgt5Tgtrvgt5Tgtqvgt5Hgtpzgtr0g4LeA4LeS4LeB4LeK4LeA4LeA4LeS4Lav4LeK4oCN4La64LeP4La94La6!5e0!3m2!1ssi!2slk!4v1743797662389!5m2!1ssi!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">

      </iframe>

    </div>
  </div>


  <!--footer-->
  <footer class="footer text-center py-4 text-white">
    <div class="container1">
      <div class="row">
    
        <div class="col-md-3">
          <h5>About Us</h5>
          <p>FitZone Fitness Center is dedicated to helping you achieve your fitness goals.</p>
        </div>
        
        <div class="col-md-3">
          <h5>Contact</h5>
          <p>(123) 456-7890<br>email@fitzone.com</p>
        </div>
       
        <div class="col-md-3">
          <h5>Location</h5>
          <p>123 Fitness Street<br>Kurunegala, Sri Lanka</p>
        </div>
       
        <div class="col-md-3">
          <h5>Follow Us</h5>
          <a href="#" class="btn btn-outline-light btn-sm">Facebook</a>
          <a href="#" class="btn btn-outline-light btn-sm">Instagram</a>
          <a href="#" class="btn btn-outline-light btn-sm">Twitter</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
