<?php

include '../config.php';
include '../db/connection.php';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {
    $lab_ref = $_POST['lab_ref'];
    $passcode = $_POST['passcode'];
    $doctor_name = $_POST['doctor_name'];
    $test_type = $_POST['test_type'];
    $results = $_POST['results'];
    $recommendations = $_POST['recommendations'];

    $sql = "INSERT INTO lab_reports (lab_ref, passcode, doctor_name, test_type, Results, Recommendations) 
            VALUES ('$lab_ref', '$passcode', '$doctor_name', '$test_type', '$results', '$recommendations')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('New record added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM lab_reports WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Record deleted successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}


$sql = "SELECT * FROM lab_reports";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Lab Reports</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px;font-size: 20px; }
        body {background-color: dodgerblue;color: white;}
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: navy; }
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

<h2>Add New Lab Report</h2>
<form method="post">
    Lab Ref: <input type="text" name="lab_ref" required><br><br>
    Passcode: <input type="text" name="passcode" required><br><br>
    Doctor Name: <input type="text" name="doctor_name" required><br><br>
    Test Type: <input type="text" name="test_type" required><br><br>
    Results: <input type="text" name="results" required><br><br>
    Recommendations: <input type="text" name="recommendations" required><br><br>
    <button type="submit" name="add">Add Report</button>
</form>
<br>
<h2>Existing Lab Reports</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Lab Ref</th>
        <th>Passcode</th>
        <th>Doctor Name</th>
        <th>Test Type</th>
        <th>Results</th>
        <th>Recommendations</th>
        <th>Actions</th>
    </tr><br>
    <?php while ($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['lab_ref'] ?></td>
        <td><?= $row['passcode'] ?></td>
        <td><?= $row['doctor_name'] ?></td>
        <td><?= $row['test_type'] ?></td>
        <td><?= $row['Results'] ?></td>
        <td><?= $row['Recommendations'] ?></td>
        <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Do you want to delete it?')">Delete</a></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
