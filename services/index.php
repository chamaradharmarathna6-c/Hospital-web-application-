<?php include '../config.php' ?>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Services</title>
  <link rel="stylesheet" href="services.css?version=<?= $version; ?>">
 </head>

<body>
<div class="navbar">
  <div class="logo"><span class="blue-text">Care Compass Hospital</div>
  <br><br><br><br>
  <ul>
    <li><a href="../home/index.php"><u>Home</u></a></li>
    <li ><a href="../About us/index.php"><u>About us</u></a></li>
    <li><a href="../feedback/index.php"><u>feedback</u></a></li>
    <li id="active"><a href="../services/index.php"><u>Services</u></a></li>
    <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
  </ul>
</div>

<section class="services">
    <h2>Caring for the health of you and your family</h2>
    <p>Use The Convenience Of Our Online Services Here</p>
    <div class="service-grid">

      <div class="service-box">
        <img src="lab report.jpg" alt="Download Lab Reports">
        <h3>DOWNLOAD LAB REPORTS</h3>
        <p>Access your laboratory test results here with ease.</p>
        <a href="../lab report/index.php">
           <button class="btn">Download</button>
          </a>
       </div>
    <div class="service-box">
        <img src="doctor consultion.jpg" alt="Consultation Bookings">
        <h3>CONSULTATION BOOKINGS</h3>
        <p>Make your consultant channeling appointment here.</p>
        <a href="../doctors/index.php">
          <button class="btn">Book Now</button>
      </a>
      </div>
     <div class="service-box">
        <img src="medical records.jpg" alt="MEDICAL RECORDS">
        <h3>MEDICAL RECORDS</h3>
        <p>Access your medical records here with ease.</p>
        <a href="../medical records/index.php">
          <button class="btn">check</button>
      </a>
      </div>
      
      <div class="service-box">
        <img src="payment.jpg" alt="Payment Portal">
        <h3>PAYMENT PORTAL</h3>
        <p>Make secure online payments for your medical bills.</p>
        <a href="../online payment/index.php">
          <button class="btn">pay Now</button>
      </a>
      </div>

      <div class="service-box">
        <img src="QUERY.jpg" alt="QUERY">
        <h3>QUERY</h3>
        <p>submit your querys here</p>
        <a href="../query/index.php">
          <button class="btn">send</button>
      </a>
      </div>

      <div class="service-box">
        <img src="appointment.jpg" alt="QUERY">
        <h3>Doctors availability</h3>
        <p>Check your doctor's hours here.</p>
        <a href="../doctor_availability/index.php">
          <button class="btn">check</button>
      </a>
      </div> </div>
  </section>
</body>
</html>
