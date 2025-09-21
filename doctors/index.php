<?php
include '../config.php';
include '../db/connection.php';

$sql = "SELECT * FROM doctors";

$doctors = [];
if ($res = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($res) > 0) {
        while ($rec = mysqli_fetch_assoc($res)) {
            $doctors[] = $rec;
        }
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors details</title>
    <link rel="stylesheet" href="doctors.css?version=<?= $version; ?>">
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

    <header>
        <h1><b>
                <center>Our Doctors</center>
            </b></h1>
    </header>
    <br>
    <div class="search-container">
        <input type="text" id="doctorSearch" placeholder="Search your doctor here..." onkeyup="searchDoctors()">
    </div>
    <br><br><br><br>
    <main>
        <section class="doctors-grid">
            <?php if (!empty($doctors)): ?>
                <?php foreach ($doctors as $doctor): ?>
  
                    <div class="doctor-card">
                        <img src="<?php echo  $doctor['avatar_path']; ?>" alt="<?php echo $doctor['avatar_path']; ?>">
                        <h3><?php echo $doctor['name']; ?></h3>
                        <p><?php echo $doctor['specialty']; ?></p>
                        <p><?php echo $doctor['qualifications']; ?></p>
                        <p><a href="https://mail.google.com/">Send email</a></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <br>
            <div>
                <a href="../Channeling/index.php">
                    <button class="channel-btn"> Click here to Channel your doctor Now</button>
                </a>
            </div>
        </section> </main>

    <script>
        function searchDoctors() {
            const searchInput = document.getElementById("doctorSearch").value.toLowerCase();
            const doctors = document.getElementsByClassName("doctor-card");

            for (let i = 0; i < doctors.length; i++) {
                let doctorName = doctors[i].getElementsByTagName("h3")[0].textContent.toLowerCase();
                let doctorSpecialty = doctors[i].getElementsByTagName("p")[0].textContent.toLowerCase();
                if (doctorName.includes(searchInput) || doctorSpecialty.includes(searchInput)) {
                    doctors[i].style.display = "";
                } else {
                    doctors[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>