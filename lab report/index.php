<?php include '../config.php' ?>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Reports</title>
    <link rel="stylesheet" href="report.css?version=<?= $version; ?>">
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
</ul>
</div>
 <div class="lab-report-container">
        <h2>Lab Reports</h2>
        <form action="db.php" method="POST">

    <div class="input-group">
        <label for="lab_ref">Lab Reference Number (printed on the bill)</label>
        <input type="text" id="lab_ref" name="lab_ref" placeholder="Ex: 0000/0000/00" required>
    </div><br><br>

    <div class="input-group">
        <label for="passcode">Passcode (printed on the bill)</label>
        <input type="password" id="passcode" name="passcode" placeholder="0002" required>
    </div><br><br>

    <button type="submit" class="submit-btn">GET LAB REPORT</button>
</form>
</div>

</body>
</html>
