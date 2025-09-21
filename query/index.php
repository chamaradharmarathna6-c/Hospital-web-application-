<?php
include '../config.php';
include '../db/connection.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = empty($_POST['name']) ? "" : $_POST['name'];
    $email = empty($_POST['email']) ? "" : $_POST['email'];
    $subject = empty($_POST['subject']) ? "" : $_POST['subject'];
    $message = empty($_POST['message']) ? "" : $_POST['message'];
    
    $sql = "INSERT INTO queries (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    $rec = mysqli_query($conn, $sql);

    if ($rec) {
        echo "<script>alert('Your query have been added successfully');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }

    mysqli_close($conn);
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Query - Care Compass Hospitals</title>
    <link rel="stylesheet" href="query.css?version=<?= $version; ?>">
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

    <div class="form">
        <h2>Submit Your Query</h2>
        <p>Have any questions about our services? Send us a message....</p>
        <form method="POST">

            <label for="name">Patient Name:</label>
            <input type="text" id="name" name="name" required placeholder="patient name">

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required placeholder="jack77@gmail.com">

            <label for="subject">Subject:</label>
            <input type="text" id="subject" name="subject" required placeholder="section name ">

            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="5" required placeholder="type your message here"></textarea>

            <button type="submit">Submit Query</button>
        </form>
    </div>
    <footer>
            <center>
                <p>&copy; 2025 Care Compass Hospitals. All rights reserved.</p>
            </center>
        </footer>
</body>
</html>
