<?php
include '../config.php';

include '../db/connection.php';


if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone_number = $_POST['phone_number'];
    $nic = $_POST['nic'];
    $email = $_POST['email'];
    $blood_group = $_POST['blood_group'];

    $sql = "INSERT INTO patient_profile (name, age, gender, phone_number, nic, email, blood_group) 
            VALUES ('$name', '$age', '$gender', '$phone_number', '$nic', '$email', '$blood_group')";
    if ($conn->query($sql) === TRUE) {
        echo "Patient added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}


if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM patient_profile WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        echo "Patient deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}


$result = $conn->query("SELECT * FROM patient_profile");
$conn->close(); 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Patient Profiles</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: white;
            background-color: dodgerblue;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: navy;
        }
        input, select, button {
            padding: 10px;
            margin: 5px;
        }
    </style>
</head>

<body>

    <h2>Manage Patient Profiles</h2>

   
    <form method="POST">
        <h3>Add Patient</h3>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <input type="text" name="phone_number" placeholder="Phone Number" required>
        <input type="text" name="nic" placeholder="NIC Number" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="blood_group" placeholder="Blood Group" required>
        <button type="submit" name="add">Add Patient</button>
    </form>

    
    <form method="POST">
        <h3>Delete Patient</h3>
        <input type="number" name="id" placeholder="Patient ID" required>
        <button type="submit" name="delete">Delete Patient</button>
    </form>

   
    <h3>Patient Records</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone Number</th>
            <th>NIC</th>
            <th>Email</th>
            <th>Blood Group</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= ($row['name']) ?></td>
                <td><?= $row['age'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['phone_number'] ?></td>
                <td><?= ($row['nic']) ?></td>
                <td><?= ($row['email']) ?></td>
                <td><?= $row['blood_group'] ?></td>
            </tr>
        <?php } ?>
    </table>

</body>

</html>

