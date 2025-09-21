<?php
include '../config.php';
include '../db/connection.php';

$sql = "SELECT * FROM staff";
$staff = [];

if ($res = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($res) > 0) {
        while ($rec = mysqli_fetch_assoc($res)) {
            $staff[] = $rec;
        }
    }
}

?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Staff Details</title>
    <link rel="stylesheet" href="staff.css?version=<?= $version; ?>">
</head>

<body>
<div class="navbar">
  <div class="logo"><span class="blue-text">Care Compass Hospital</div>
  <br><br><br><br>
  <ul>
    <li><a href="../home/index.php"><u>Home</u></a></li>
    <li ><a href="../About us/index.php"><u>About us</u></a></li>
    <li><a href="../feedback/index.php"><u>feedback</u></a></li>
    <li><a href="../services/index.php"><u>Services</u></a></li>
    <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
  </ul>
</div>

    <header>
      
        <h1><b><center>Our Hospital Staff</center></b></h1>
    </header>
    
    <br><br><br><br>
    <main>
        <section class="staff-grid">
           
          
            <?php if (!empty($staff)): ?>
                <?php foreach ($staff as $staff): ?>
  
                    <div class="staff-card">
                        <img src="<?php echo  $staff['avatar_path']; ?>" alt="<?php echo $staff['avatar_path']; ?>">
                        <h3><?php echo $staff['name']; ?></h3>
                        <p><?php echo $staff['specialty']; ?></p>
                        <p><?php echo $staff['qualifications']; ?></p>
                        <p><a href="https://mail.google.com/">Send email</a></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <br>
        </section>
    </main> <br>
    <script>
        function searchStaff() {
            const searchInput = document.getElementById("staffSearch").value.toLowerCase();
            const staffCards = document.getElementsByClassName("staff-card");

            for (let i = 0; i < staffCards.length; i++) {
                let staffName = staffCards[i].getElementsByTagName("h3")[0].textContent.toLowerCase();
                let staffRole = staffCards[i].getElementsByTagName("p")[0].textContent.toLowerCase();
                if (staffName.includes(searchInput) || staffRole.includes(searchInput)) {
                    staffCards[i].style.display = "";
                } else {
                    staffCards[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>
