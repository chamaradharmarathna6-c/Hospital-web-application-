<?php
include '../config.php';
session_start();
?>

<html>
<head>
    <title>Care Compass Hospital</title>
    <link rel="stylesheet" href="home.css?version=<?= $version; ?>">
  <script>
        function handleSearch() {
            const query = document.getElementById("search-input").value.toLowerCase();

            if (query === "services") {
                window.location.href = "../services/index.php";
            } else if (query === "lab") {
                window.location.href = "../lab report/index.php";
            } else if (query === "emergency") {
                window.location.href = "../emergency/index.php";
            } else {
                alert("Sorry, Your serach result is not found   for  : " + query + ", Please try again.");
            }
        }
    </script>
</head>

<body>
<div class="navbar">
  <div class="logo"><span class="blue-text">Care Compass Hospital</div>
  <br><br><br><br>
  <ul>
    <li id="active"><a href="../home/index.php"><u>Home</u></a></li>
    <li><a href="../About us/index.php"><u>About us</u></a></li>
    <li><a href="../feedback/index.php"><u>feedback</u></a></li>
    <li><a href="../services/index.php"><u>Services</u></a></li>
    <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
    <a href="../loging/index.php" class="sign-in-button"><b>Sign in</b></a>

    <div class="search-bar">
        <input type="text" id="search-input" placeholder="Search here..." />
        <button type="button" id="search-btn" onclick="handleSearch()">Search</button>
  </ul>
</div>

    <div class="body_test"></div>
    <br><br><br><br>
<section class="channeling">
        <div class="details-text">
            <h1>Doctors channeling</h1>
            <br><br>
            <h2><b>We`re determined for your better life.</b></h2>
            <br>
            <h3>You can get the care you need 24hrs-be it online or in person. you will be treated by caring specialist doctors. </h3>
            <br>
            <a href="../doctors/index.php">
                <button class="btn">Book Now</button></a>
         </div>
        <div class="dr-image">
            <img src="doctor.jpg" alt="Doctor">
        </div>
    </section>
    <br>

    <section class="channeling">
        <div class="details-text">
            <h1>ONLINE-REGISTRATION (Patient profile)</h1>
            <br><br><br>
          <h3>Save time by completing your registration here before your visit. </h3>
            <br>
            <a href="../patient-profile/index.php">
                <button class="btn">Register</button></a>

        </div>
        <div class="dr-image">
            <img src="register.png" alt="patients">
        </div>
    </section>
    <br>

    <section class="channeling">
        <div class="details-text">
            <h1>Staff </h1>
            <br><br>
            <h2><b>Committed to providing the best support for your health.</b></h2>
            <br>
            <h3>Our dedicated staff is here to assist you with all your healthcare needs, available both online and in person.. </h3>
            <br>
            <a href="../staff_profile/index.php">
                <button class="btn">visit</button></a>
        </div>
        <div class="dr-image">
            <img src="staff.jpg" alt="staff">
        </div>
    </section>
    <br>
    <footer>
        <center>
            <p>&copy; 2025 Care Compass Hospitals. All rights reserved.</p>
        </center>
    </footer>
</body>
</html>