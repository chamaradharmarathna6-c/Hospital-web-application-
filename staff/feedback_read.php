<?php

include '../config.php';
include '../db/connection.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM hospital_feedback");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hospital Feedback</title>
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
    <h1>Hospital Feedback Form</h1>

    <h2>Feedback Records</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Procedure Section</th>
            <th>Doctor</th>
            <th>Pharmacy</th>
            <th>Medication</th>
            <th>Appointment</th>
            <th>Info</th>
            <th>Courtesy</th>
            <th>Professionalism</th>
            <th>Facilities</th>
            <th>Quality of Care</th>
            <th>Branch</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['procedure_section'] ?></td>
                <td><?= $row['doctor'] ?></td>
                <td><?= $row['pharmacy'] ?></td>
                <td><?= $row['medication'] ?></td>
                <td><?= $row['appointment'] ?></td>
                <td><?= $row['info'] ?></td>
                <td><?= $row['courtesy'] ?></td>
                <td><?= $row['professionalism'] ?></td>
                <td><?= $row['facilities'] ?></td>
                <td><?= $row['quality_of_care'] ?></td>
                <td><?= $row['branch'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>

<?php $conn->close(); ?>
