<?php
include '../config.php';
include '../db/connection.php';
?>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records Login</title>
    <link rel="stylesheet" href="records.css?version=<?= $version; ?>">
</head>

<body>
<div class="navbar">
  <div class="logo"><span class="blue-text">Care Compass Hospital</div>
  <br><br><br><br>
  <ul>
    <li><a href="../home/index.php"><u>Home</u></a></li>
    <li><a href="../About us/index.php"><u>About us</u></a></li>
    <li><a href="../feedback/index.php"><u>feedback</u></a></li>
    <li><a href="../services/index.php"><u>Services</u></a></li>
    <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
  </ul><br><br><br>
  </div>
    <div class="login-container">
        <h1>Medical Records </h1>
        <br><br><br><br>
        <form action="db.php" method="POST">
            <label for="patient_id">Patient ID:</label>
            <input type="text" id="patient_id" name="patient_id"  placeholder="Patient Name"  required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Patient password" required>
            <br><br>
            
            <button type="submit">View Records</button>
        </form>
    </div>
</body>
</html>
