<?php
include '../config.php';
include '../db/connection.php';
session_start();

if (!isset($_SESSION['admin_username'])) {
    header("location: http://localhost/care-hospital/Administrator/login");
    exit();
}

$doctorCount = $conn->query("SELECT COUNT(*) AS count FROM doctors")->fetch_assoc()['count'];
$staffCount = $conn->query("SELECT COUNT(*) AS count FROM staff")->fetch_assoc()['count'];
$patientCount = $conn->query("SELECT COUNT(*) AS count FROM patient_profile")->fetch_assoc()['count'];
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .logout-btn {
            background-color: navy;
            color: white;
            padding: 15px 15px;
            border: none;
            cursor: pointer;
            position: absolute;
            top: 100px;
            right: 35px;
            font-size: 19px;
            border-radius: 5px;
        }
    </style>


</head>

<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li onclick="showSection('dashboard')">Dashboard</li>
            <li onclick="location.href='doctors.php'">Doctors</li>
            <li onclick="location.href='staff.php'">Staff</li>
            <li onclick="location.href='patient_profile.php'">Patients</li>
            <li onclick="location.href='queries.php'">Queries</li>
        </ul>
    </div>

    <div class="content">
        <header>
            <h1>Admin Dashboard</h1>
            <button class="logout-btn">Logout</button>
        </header>

        <section id="dashboard">
            <h2>Dashboard Overview</h2>
            <div class="stats">
                <div class="card">Doctors: <span id="doctorCount"><?= $doctorCount ?></span></div>
                <div class="card">Staff: <span id="staffCount"><?= $staffCount ?></span></div>
                <div class="card">Patients: <span id="patientCount"><?= $patientCount ?></span></div>
            </div>
        </section>
    </div>

    <script>
        document.querySelector(".logout-btn").addEventListener("click", function() {
            fetch("logout.php").then(() => {
                location.href = "http://localhost/care-hospital/administrator/login/index.php";
            });
        });
    </script>

</body>

</html>