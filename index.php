<?php
session_start();

if (!isset($_SESSION['userID'])){
  header("Location: login.html");
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <title>Document</title>
    <style>
      html, body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
      }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <div class="logo">GreenLife Wellness</div>  
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="UserPages/inquiry.php">Inquiries</a></li>
                <li><a href="UserPages/appointment.php">Appointment</a></li>
                <li><a href="UserPages/view_replies.php">Replies</a></li>
                <li><a href="about.html">About</a></li>
            </ul>
            <div class="auth-buttons">
                <a href="login.html" class="home-loginBTN">Login</a>
                <a href="UserPages/user_register.html" class="home-registerBTn">Register</a>
                <a href="logout.php" id="logout-button" class="home-loginBTN">Logout</a>
            </div>
        </nav>
    </header>

    <div class="search-bar-container" style="display:flex;justify-content:center;margin:30px 0;">
      <input type="text" id="search-bar" placeholder="Search services..." style="padding:10px 18px;font-size:18px;width:320px;border-radius:8px;border:1px solid #d4c5a9;">
    </div>

    <div id="home" class="home-text">
        <h1> Welcome to GreenLife Wellness Clinic </h1>
        <p>Find your balance and nurture your soul with natural therapies, holistic healing and a mindful living</p>
    </div>

    <div id="services" class="service-text">
        <h1> Our Wellness Services</h1>
        <p> Experience comprehensive holisitc health seervices tailored to your needs</p>
    </div>

    <div class="card-container">
      <div class="card">
        <img src="images/Image1.jpg">
        <div class="card-content">
          <h3>Ayurvedic Therapy</h3>
          <p>Discover balance and wellness through tested and verified Ayuverdic treatments tailored to your needs.</p>
        </div>
      </div>

      <div class="card">
        <img src="images/Image2.jpg">
        <div class="card-content">
          <h3>Yoga and Meditation</h3>
          <p>Join our calming and relaxing yoga and meditation sessions to improve your flexibility and clear your mind.</p>
        </div>
      </div>

      <div class="card">
        <img src="images/Image3.jpg">
        <div class="card-content">
          <h3>Diet consultation</h3>
          <p>Get personalized guidnace on your diet that suits your life style and helps achieve your goals.</p>
        </div>
      </div>

      <div class="card">
        <img src="images/Image4.jpg">
        <div class="card-content">
          <h3>Physiotherapy</h3>
          <p>Our physiotherapists help you recover your physical strength and manage pain through effective techniques.</p>
        </div>
      </div>

      <div class="card">
        <img src="images/Image5.jpg">
        <div class="card-content">
          <h3>Massage therapy</h3>
          <p>Unwind with therapeutic messages to relieve tension and help heal your body.</p>
        </div>
      </div>

      <div class="card">
        </ahref><img src="images/Image6.jpg">
        <div class="card-content">
          <h3>Therapy</h3>
          <p>Open up to our renowned therapist and allow them to help guide you through your issues.</p>
        </div>
      </div>
    </div>

    <footer class="homepage-footer">
      <img src="images/logo.png" class="footer-logo">
    </footer>

  <script>
  document.getElementById('search-bar').addEventListener('input', function() {
    let filter = this.value.toLowerCase();
    let cards = document.querySelectorAll('.card-container .card');
    cards.forEach(function(card) {
        let title = card.querySelector('h3').textContent.toLowerCase();
        let desc = card.querySelector('p').textContent.toLowerCase();
        if (title.includes(filter) || desc.includes(filter)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
    });
    </script>
    
</body>
</html>