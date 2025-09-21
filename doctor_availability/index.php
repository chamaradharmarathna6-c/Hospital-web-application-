<?php
include '../config.php';
include '../db/connection.php';

$sql = "SELECT * FROM doctor_availability";
$doctor_availability = [];

if ($res = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($res) > 0) {
        while ($rec = mysqli_fetch_assoc($res)) {
            $doctor_availability[] = $rec;
        }
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors Availability</title>
    <link rel="stylesheet" href="doctor_availability.css?version=<?= $version; ?>">
</head>
<body>

<div class="navbar">
    <div class="logo"><span class="blue-text">Care Compass Hospital</span></div>
    <ul>
        <li><a href="../home/index.php"><u>Home</u></a></li>
        <li><a href="../About us/index.php"><u>About Us</u></a></li>
        <li><a href="../feedback/index.php"><u>Feedback</u></a></li>
        <li><a href="../services/index.php"><u>Services</u></a></li>
        <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT</b></a></li>
    </ul>
</div>

<header>
    <h1><b><center>Doctors Availability</center></b></h1>
</header>

<main>
    <section class="availability-table">
        <?php if (!empty($doctor_availability)): ?>
            <table border="1" cellspacing="0" cellpadding="10">
                
                    <tr>
                        <th>Doctor Name</th>
                        <th>Specialty</th>
                        <th>Available Days</th>
                        <th>Available Time</th>
                        <th>Branch</th>
                    </tr>
                
                    <?php foreach ($doctor_availability as $doctor): ?>
                        <tr>
                            <td><?php echo ($doctor['doctor_name']); ?></td>
                            <td><?php echo ($doctor['specialty']); ?></td>
                            <td><?php echo ($doctor['available_days']); ?></td>
                            <td><?php echo ($doctor['available_time']); ?></td>
                            <td><?php echo ($doctor['branch']); ?></td>
                        </tr>
                    <?php endforeach; ?>
             </table>
        <?php else: ?>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
