<?php
require_once 'config.php';
require_login(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NexCipta | Drone Surveillance</title>
  <link rel="icon" type="image/png" href="IMG\logo head.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <script defer src="js/script.js"></script>
</head>
<body>

  <!-- HEADER -->
  <header class="navbar">
    <div class="logo">
        <a href="home.php">
      <img src="IMG\NexCiptaLogo.png" alt="NexCipta Logo">
    </div>
    <nav>
      <ul>
        <li><a href="home.php">HOME</a></li>
        <li class="dropdown">
          <a href="#" class="active">SERVICES ▾</a>
          <ul class="dropdown-content">
            <li><a href="sds.php" class="active">Drone Surveillance</a></li>
            <li><a href="sdm.php">Drone Mapping</a></li>
            <li><a href="ssm.php">Support & Maintenance</a></li>
      </ul>
    </li>
        <li><a href="about.php">ABOUT</a></li>
        <li><a href="contact.php">CONTACT</a></li>
        <li><a href="logout.php">LOG OUT</a></li>
      </ul>
    </nav>
    <div class="search-bar">
      <input type="text" placeholder="Search..." id="searchInput">
    </div>
  </header>

<section class="profile-container">
  <div class="profile-left">
      <img class="avatar" src="IMG\userprofile.png" alt="Profile Avatar">

      <div class="left-info">
          <h3>Bio</h3>
          <p>Cybersecurity enthusiast exploring red team & defense tactics. Growing sifu energy one exploit at a time.</p>

          <h3>Skills</h3>
          <ul>
              <li>Penetration Testing</li>
              <li>Network Security</li>
              <li>Malware Analysis</li>
              <li>Incident Response</li>
              <li>Linux Systems</li>
          </ul>
      </div>
  </div>

  <div class="profile-right">
      <!-- Nama akan muncul sini bila save -->
      <h2 class="profile-title" id="displayName">PROFILE</h2>

      <label>Full Name</label>
      <input id="name" type="text" placeholder="Enter full name">

      <label>Username</label>
      <input id="username" type="text" placeholder="Enter username">

      <label>Email</label>
      <input id="email" type="email" placeholder="Enter email">

      <label>Phone Number</label>
      <input id="phone" type="text" placeholder="Enter phone number">

      <label>Location</label>
      <input id="location" type="text" placeholder="Enter location">

      <label>Date of Birth</label>
      <input id="dob" type="text" placeholder="Enter date of birth">

      <button class="save-btn" onclick="saveProfile()">Save Profile</button>
      <p id="saveMessage" style="color:#248f24; margin-top:10px; font-size:14px;"></p>
  </div>

</section>

<script>
// Auto load data when page buka/refresh
document.getElementById("displayName").innerText = localStorage.getItem("p_name_title") || "PROFILE";
document.getElementById("name").value = localStorage.getItem("p_name") || "";
document.getElementById("username").value = localStorage.getItem("p_username") || "";
document.getElementById("email").value = localStorage.getItem("p_email") || "";
document.getElementById("phone").value = localStorage.getItem("p_phone") || "";
document.getElementById("location").value = localStorage.getItem("p_location") || "";
document.getElementById("dob").value = localStorage.getItem("p_dob") || "";

function saveProfile(){
    const name = document.getElementById("name").value;

    localStorage.setItem("p_name_title", name);
    localStorage.setItem("p_name", name);
    localStorage.setItem("p_username", document.getElementById("username").value);
    localStorage.setItem("p_email", document.getElementById("email").value);
    localStorage.setItem("p_phone", document.getElementById("phone").value);
    localStorage.setItem("p_location", document.getElementById("location").value);
    localStorage.setItem("p_dob", document.getElementById("dob").value);

    document.getElementById("displayName").innerText = name;

    const msg = document.getElementById("saveMessage");
    msg.innerText = "Profile Updated!";
    
    setTimeout(() => { msg.innerText = ""; }, 3000);
}

</script>

<!-- FOOTER -->
<footer>
  <div class="footer-content">
    <div class="footer-logo">
      <img src="IMG\NexCiptaLogo.png" alt="NexCipta Logo">
    </div>

    <div class="footer-links">
      <h3>Follow Us</h3>
      <p>
        <a href="https://www.facebook.com" target="_blank">Facebook</a><br> 
        <a href="https://www.instagram.com" target="_blank">Instagram</a><br> 
        <a href="https://www.x.com" target="_blank">Twitter</a>
      </p>
    </div>

    <div class="footer-hours">
      <h3>Business Hours</h3>
      <p>Monday to Friday,<br>9 AM – 6 PM</p>
    </div>

    <div class="footer-contact">
      <h3>Contact Us</h3>
      <p>
        <i class="fa-solid fa-location-dot"></i> Level 12, Aetheris Tower,<br>
        Jalan Rencana 9, NeoTech District,
        63000 Cyberjaya,<br>
        Selangor, Malaysia
      </p>
      <p>
        <i class="fa-solid fa-map-pin"></i> 2.9284, 101.6571<br>
        <i class="fa-solid fa-envelope"></i> enquiries@nexcipta.com<br>
        <i class="fa-solid fa-phone"></i> +60 3 7770 8822 / 8823
      </p>
    </div>
  </div>

  <p class="copyright">
    Copyright © 2025 NexCipta | All Rights Reserved
  </p>
</footer>

</body>
</html>