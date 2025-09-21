<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="staff.css">

    <style>
        .show {
            background-color: navy;
            color: white;
            padding: 25px;
            font-size: 20px;
            border-radius: 8px;
            width: 200px;
            text-align: center;
            font-weight: bold;
        }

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

    <?php

    include '../config.php';
    include '../db/connection.php';

    session_start();

    if (!isset($_SESSION['staff_username'])) {
        header("location: http://localhost/care-hospital/staff/login");
    }

    $medicalCount = $conn->query("SELECT COUNT(*) AS count FROM medical_records")->fetch_assoc()['count'];
    $labCount = $conn->query("SELECT COUNT(*) AS count FROM lab_reports")->fetch_assoc()['count'];
    $paymentCount = $conn->query("SELECT COUNT(*) AS count FROM payments")->fetch_assoc()['count'];
    $hospital_feedbackCount = $conn->query("SELECT COUNT(*) AS count FROM hospital_feedback")->fetch_assoc()['count'];
    $doctoravailabilityCount = $conn->query("SELECT COUNT(*) AS count FROM doctor_availability")->fetch_assoc()['count'];
    $conn->close();
    ?>

    <div class="sidebar">
        <h2>Staff Panel</h2>
        <button class="logout-btn">Logout</button>
        <ul>
            <li onclick="('dashboard')">Dashboard</li>
            <li onclick="location.href='medical_records.php'">medical records</li>
            <li onclick="location.href='lab_reports.php'">Lab reports</li>
            <li onclick="location.href='doctor_availability.php'">doctors availability</li>
            <li onclick="location.href='payment.php'">payments</li>
            <li onclick="location.href='feedback_read.php'">feedback</li>
            <li onclick="location.href='appointment.php'">Appointment</li>
        </ul>
    </div>

    <div class="content">
        <header>
            <h1>Staff Dashboard</h1>
        </header>

        <section id="dashboard">
            <h2>Dashboard Overview</h2>
            <div class="stats">
                <div class="show">Medical Records: <span id="medical-records"><?= $medicalCount ?></span></div>
                <div class="show">Lab Reports: <span id="lab-reports"><?= $labCount ?></span></div>
                <div class="show">Doctors Availability: <span id="doctors-availability"><?= $doctoravailabilityCount ?></span></div>
                <div class="show">Payments: <span id="payments"><?= $paymentCount ?></span></div>
                <div class="show">Feedback: <span id="hospital-feedback"><?= $hospital_feedbackCount ?></span></div>
            </div>
        </section>

        <script>
            document.querySelector(".logout-btn").addEventListener("click", function() {
                fetch("logout.php").then(() => {
                    location.href = "http://localhost/care-hospital/staff/login/index.php";
                });
            });
        </script>


</body>

</html>