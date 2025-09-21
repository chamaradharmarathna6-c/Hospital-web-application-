<?php include '../config.php' ?>
<?php
include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = empty($_POST['name']) ? "" : $_POST['name'];
    $age = empty($_POST['age']) ? "" : $_POST['age'];
    $gender = empty($_POST['gender']) ? "" : $_POST['gender'];
    $phone_number = empty($_POST['phone']) ? "" : $_POST['phone'];
    $nic = empty($_POST['nic']) ? "" : $_POST['nic'];
    $email = empty($_POST['email']) ? "" : $_POST['email'];
    $blood_group = empty($_POST['blood_group']) ? "" : $_POST['blood_group'];
    
 $sql = "INSERT INTO patient_profile(name,age,gender,phone_number,nic,email,blood_group) 
    VALUES ('$name', '$age', '$gender', '$phone_number', '$nic','$email','$blood_group')";
    $rec = mysqli_query($conn, $sql);

    if ($rec) {
        $_SESSION['email'] = $email;
        echo "<script>alert('Your registration is successfully');</script>";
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
    <title>Patient Profile</title>
    <link rel="stylesheet" href="patient.css?version=<?= $version; ?>">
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

    <div class="container">
        <header>
            <h1>Patient Profile</h1>
        </header>
        <section class="profile-info">
            <h2>Personal Information</h2>
         <form id="personal-info-form" method="POST">
           <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="" required placeholder="Enter your full name">

                <label for="age">Age:</label>
                <input type="number" id="age" name="age" value="" required placeholder="10">

                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required>

                    <option value="Male" selected>Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>

                <label for="contact">Phone number:</label>
                <input type="tel" id="number" name="phone" required pattern="[0-9]{10}" placeholder="Enter your phone number">

                <label for="age">National ID</label>
                <input type="text" id="text" name="nic" required placeholder="2558624586 V">

                <label for="age">Email address</label>
                <input type="email" id="email" name="email" required placeholder="kasun55@gmail.com">

                <label for="blood group">blood group:</label>
                <select id="text" name="blood_group" required>

                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>

                <button type="submit">Register</button>
            </form>
    </div>
</body>
</html>