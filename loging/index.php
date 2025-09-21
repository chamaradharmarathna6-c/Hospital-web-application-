<?php
include '../config.php';
include '../db/connection.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $patient_id  = empty($_POST['patient_id']) ? "" : $_POST['patient_id'];
    $password  = empty($_POST['password']) ? "" : $_POST['password'];

    $query = "SELECT * FROM opd_users WHERE patient_id = '$patient_id'";
    if ($result = mysqli_query($conn, $query)) {
        if (mysqli_num_rows($result) > 0) {
            while ($record = mysqli_fetch_assoc($result)) {
                if ($record['password'] == $password) {
                    $_SESSION['email'] = $record['email'];
                    echo "<script>alert('You have successfully logged in'); window.location.href = 'http://localhost/care-hospital/services/';</script>";
                } else {
                    echo "<script>alert('Wrong password! Please try again');</script>";
                }
            }
        } else {
            echo "<script>alert('Incorrect Patient ID! Please try again');</script>";
        }
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,intial-scale=1.0">
    <title>Login form</title>
    <link rel="stylesheet" href="loging.css?version=<?= $version; ?>">
</head>

<body>
<div class="navbar">
    <div class="logo"><span class="blue-text">Care Compass Hospital</span></div>
    <br><br><br><br>
    <ul>
        <li id="active"><a href="../home/index.php"><u>Home</u></a></li>
        <li><a href="../About us/index.php"><u>About us</u></a></li>
        <li><a href="../feedback/index.php"><u>feedback</u></a></li>
        <li><a href="../services/index.php"><u>Services</u></a></li>
        <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
    </ul>
</div>

<br>
<h1 class="header-title">Care Compass Hospitals</h1>
<form class="form" method="POST">
    <h1>LOGIN</h1>

    <p id="userMessage" style="color: white; font-weight: bold; text-align: center;"></p>
    <input type="text" name="patient_id" class="box" placeholder="Patient ID number" required>
    <input type="password" name="password" class="box" placeholder="Enter password" required>
    <input type="submit" value="LOGIN" id="submit">
    <p><center><b>(PLEASE REFER TO BILL FOR PATIENT ID NUMBER & PASSWORD)</b></center></p>
</form>

</body>
</html>
