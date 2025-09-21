<?php

include '../config.php';
include '../db/connection.php';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $patient_id = $_POST['patient_id'];
    $doctor_name = $_POST['doctor_name'];
    $specialty = $_POST['specialty'];
    $record = $_POST['record'];

    $sql = "INSERT INTO medical_records (patient_id, doctor_name, specialty, record) 
            VALUES ('$patient_id', '$doctor_name', '$specialty', '$record')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New record added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM medical_records WHERE medical_id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Record deleted successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}


$sql = "SELECT * FROM medical_records";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medical Records</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px;font-size: 20px; }
        body {background-color: dodgerblue;color: white;}
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; }
        th { background-color:navy; }
        form { margin-bottom: 20px; }
        button[type="submit"] {
        background-color:navy;
        color: white; 
        padding: 12px 20px; 
        text-align: center; 
        font-size: 16px; 
    }
    </style>
</head>
<body>

<h2>Add New Medical Record</h2>
<form method="post">
    Patient ID: <input type="text" name="patient_id" required><br><br>
    Doctor Name: <input type="text" name="doctor_name" required><br><br>
    Specialty: <input type="text" name="specialty" required><br><br>
    Record: <textarea name="record" required></textarea><br><br>
    <button type="submit" name="add">Add Record</button>
</form>
<br>

<h2>Existing Medical Records</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Patient ID</th>
        <th>Doctor Name</th>
        <th>Specialty</th>
        <th>Record</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['medical_id'] ?></td>
        <td><?= $row['patient_id'] ?></td>
        <td><?= $row['doctor_name'] ?></td>
        <td><?= $row['specialty'] ?></td>
        <td><?= $row['record'] ?></td>
        <td><a href="?delete=<?= $row['medical_id'] ?>" onclick="return confirm('Do you want to delete this record?')">Delete</a></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
