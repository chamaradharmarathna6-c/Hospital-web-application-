<?php
include '../config.php';
include '../db/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $full_name = empty($_POST['full_name']) ? "" : $_POST['full_name'];
    $email = empty($_POST['email']) ? "" : $_POST['email'];
    $phone_number = empty($_POST['phone_number']) ? "" : $_POST['phone_number'];
    $inquiries = empty($_POST['inquiries']) ? "" : $_POST['inquiries'];
    

    $sql = "INSERT INTO emergency  (full_name,email,phone_number,inquiries) 
            VALUES ('$full_name','$email','$phone_number','$inquiries' )";

    $rec = mysqli_query($conn, $sql);

    if ($rec) {
        echo "<script>alert('Your inquiries have been added successfully');</script>";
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
    <title>Emergency Hospital</title>
    <link rel="stylesheet" href="emergancy.css?version=<?= $version; ?>">
</head>
<body>
<div class="navbar">
  <div class="logo"><span class="blue-text">Care Compass Hospital</div>
  <br><br><br><br>
  <ul>
    <li ><a href="../home/index.php"><u>Home</u></a></li>
    <li ><a href="../About us/index.php"><u>About us</u></a></li>
    <li><a href="../feedback/index.php"><u>feedback</u></a></li>
    <li><a href="../services/index.php"><u>Services</u></a></li>
    <li id="active"><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
</ul></div>

<div class="name">
        <header>
            <div class="logo">
                <h1>Compass Hospitals Emergency Care</h1>
            </div>
        </header>

        <section id="home" class="section">
            <h2>Welcome to Care Compass Hospitals Emergency Care</h2>
            <p>We provide 24/7 emergency services for all your healthcare needs.</p>
        </section>

        <section id="services" class="section">
            <h2>Emergency Services</h2>
            <p>Our emergency department is equipped to handle any urgent medical situations with care and efficiency.</p>
        </section>

    <section id="contact" class="section">
            <h2>Quick Contact Us</h2>
            <br>
            <p>For emergency assistance, please call our helpline:</p>
            <p>Hotline: <a href="7788">7788</a> </p>
            <p>Email: <a href="https://mail.google.com/">Careemerge22host@gmail.com</a></p> <br><br>
            
            <div class="network">
                <h2>Care Compass Hospitals network</h2>
                <ul>
                    <li>Care Compass Hospitals - Kandy</li>
                    <li>Care Compass Hospitals - colombo</li>
                    <li>Care Compass Hospitals - Kurunegala</li>
                </ul></div>
                <br><br>
            
                <div class="network">
                <h2>NETWORK CONTACTS</h2>
                <ul>
                    <li>Care Compass Hospitals - Kandy: +94 11 466 5500</li>
                    <li>Care Compass Hospitals - colombo: +94 11 452 4400</li>
                    <li>Care Compass Hospitals - Kurunegala: +94 11 452 3300</li>
               </ul></div>
          </section>
    
    <section id="registration" class="section">
            <h2>Please contact us for inquiries</h2>
            <form action="" method="post">
                <input type="text" name="full_name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="tel" name="phone_number" placeholder="Phone Number" required>
                <textarea  name="inquiries"   placeholder=" type your inquiries"></textarea>
                <button type="submit">Submit</button>
            </form>
        </section>
</body>
</html>
