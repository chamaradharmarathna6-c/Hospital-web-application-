<?php

include '../config.php';
include '../db/connection.php';

$sql = "SELECT * FROM payments";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments Details</title>
    <style>
        body { font-family: Arial, sans-serif;font-size: 25px; }
        body{background-color: dodgerblue; color: white;}
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid; padding: 10px; text-align:center; }
        th { background-color:navy; color: white;font-size: 20px; }
    </style>
</head>
<body>
    <h2>Payments Details</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Patient ID</th>
            <th>Patient Name</th>
            <th>Payment Category</th>
            <th>Amount</th>
            <th>Payer Name</th>
            <th>NIC</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Bank Name</th>
            <th>Payment Type</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . ($row['id']) . "</td>";
                echo "<td>" . ($row['patient_id']) . "</td>";
                echo "<td>" . ($row['patient_name']) . "</td>";
                echo "<td>" . ($row['payment_category']) . "</td>";
                echo "<td>" . ($row['amount']) . "</td>";
                echo "<td>" . ($row['payer_name']) . "</td>";
                echo "<td>" . ($row['nic']) . "</td>";
                echo "<td>" . ($row['contact']) . "</td>";
                echo "<td>" . ($row['email']) . "</td>";
                echo "<td>" . ($row['bank_name']) . "</td>";
                echo "<td>" . ($row['payment_type']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11'>No  payment records found</td></tr>";
        }
        $conn->close();
        ?>

    </table>
</body>
</html>
