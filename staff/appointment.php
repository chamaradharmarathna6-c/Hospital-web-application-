<?php
include '../config.php';
include '../db/connection.php';

$sql = "SELECT * FROM e_channeling";
$result = $conn->query($sql);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data View - E-Channeling</title>
    <style>
        body{
            background-color: dodgerblue;
            color: white;
            font-size: 18px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border: 3px solid white;
        }
        th {
            background-color:navy;
        }
    </style>
</head>
<body>

<h1>Patient E-Channeling appointments</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Date of Birth</th>
        <th>Gender</th>
        <th>NIC</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Address</th>
        <th>Doctor</th>
        <th>Consultation Type</th>
        <th>Reason</th>
        <th>Payment Method</th>
    </tr>

    <?php
    
    if ($result->num_rows > 0) {
       
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["fullname"] . "</td>
                    <td>" . $row["dob"] . "</td>
                    <td>" . $row["gender"] . "</td>
                    <td>" . $row["nic"] . "</td>
                    <td>" . $row["contact"] . "</td>
                    <td>" . $row["email"] . "</td>
                    <td>" . $row["address"] . "</td>
                    <td>" . $row["doctor"] . "</td>
                    <td>" . $row["consultation_type"] . "</td>
                    <td>" . $row["reason"] . "</td>
                    <td>" . $row["payment_method"] . "</td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='12'>No data found</td></tr>";
    }
    ?>

</table>
</body>
</html>
