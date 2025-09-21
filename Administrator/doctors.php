<?php
include '../config.php';

include '../db/connection.php';


if (isset($_POST['add'])) {
    $doctor_id = $_POST['doctor_id'];
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    $qualifications = $_POST['qualifications'];
    $email = $_POST['email'];
    $avatar_path = $_POST['avatar_path'];

    $sql = "INSERT INTO doctors (doctor_id, name, specialty, qualifications, email, avatar_path) 
            VALUES ('$doctor_id', '$name', '$specialty', '$qualifications', '$email', '$avatar_path')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Doctor added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    
}


if (isset($_POST['delete'])) {
    $doctor_id = $_POST['doctor_id'];
    $sql = "DELETE FROM doctors WHERE doctor_id='$doctor_id'";
    
    if ($conn->query($sql) === TRUE) {
        echo "Doctor deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}


$result = $conn->query("SELECT * FROM doctors");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors</title>
    <style>
        body { font-family: Arial, sans-serif; }
        body {background-color: dodgerblue;}
        body {color:white;}
        body {font-size: 20px;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 20px; text-align: center; }
        th { background-color: navy; }
        form { margin-top: 20px; }
        input, button { padding: 10px; margin: 5px; }
        
    </style>
</head>
<body>


    <h2>Manage Doctors</h2>
    
    <form method="POST">
        <input type="text" name="doctor_id" placeholder="Doctor ID" required>
        <input type="text" name="name" placeholder="Doctor Name" required>
        <input type="text" name="specialty" placeholder="Specialty" required>
        <input type="text" name="qualifications" placeholder="Qualifications" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="avatar_path" placeholder="Avatar Path">
        <button type="submit" name="add">Add Doctor</button>
    </form>
    <h2>Delete Doctors</h2>
    <form method="POST">
        <input type="text" name="doctor_id" placeholder="Doctor ID to Delete" required>
        <button type="submit" name="delete">Delete Doctor</button>
    </form>

    <h2>Doctor List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Doctor ID</th>
            <th>Name</th>
            <th>Specialty</th>
            <th>Qualifications</th>
            <th>Email</th>
            <th>Avatar</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['doctor_id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['specialty'] ?></td>
            <td><?= $row['qualifications'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><img src="<?= $row['avatar_path'] ?>" width="50"></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>


