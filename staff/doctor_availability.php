<?php

include '../config.php';
include '../db/connection.php';



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $doctor_name = $_POST['doctor_name'];
    $specialty = $_POST['specialty'];
    $available_days = $_POST['available_days'];
    $available_time = $_POST['available_time'];
    $branch = $_POST['branch'];

    if (empty($id)) { 
        $query = "INSERT INTO doctor_availability (doctor_name, specialty, available_days, available_time,branch)
                  VALUES ('$doctor_name', '$specialty', '$available_days', '$available_time','$branch')";
    } else { 
        $query = "UPDATE doctor_availability
                  SET doctor_name = '$doctor_name', specialty = '$specialty', available_days = '$available_days', available_time = '$available_time',branch = '$branch'
                  WHERE id = $id";
    }

    
    if (mysqli_query($conn, $query)) {
        echo "Data successfully saved!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM doctor_availability WHERE id = $delete_id";
    if (mysqli_query($conn, $delete_query)) {
        echo "Record deleted successfully!";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}


$doctor = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM doctor_availability WHERE id = $id");
    $doctor = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Availability</title>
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
    <h2><?php echo $doctor ? 'Edit' : 'Add'; ?> Doctor Availability</h2>
    <form method="POST" action="doctor_availability.php">
        <input type="hidden" name="id" value="<?php echo $doctor['id'] ?? ''; ?>">

        <label for="doctor_name">Doctor Name:</label>
        <input type="text" id="doctor_name" name="doctor_name" value="<?php echo $doctor['doctor_name'] ?? ''; ?>" required><br><br>

        <label for="specialty">Specialty:</label>
        <input type="text" id="specialty" name="specialty" value="<?php echo $doctor['specialty'] ?? ''; ?>" required><br><br>

        <label for="available_days">Available Days (comma separated):</label>
        <input type="text" id="available_days" name="available_days" value="<?php echo $doctor['available_days'] ?? ''; ?>" required><br><br>
        

        <label for="available_time">branch name:</label>
        <input type="text" id="branch" name="branch" value="<?php echo $doctor['branch'] ?? ''; ?>" required><br><br>


        <label for="available_time">Available Time:</label>
        <input type="time" id="available_time" name="available_time" value="<?php echo $doctor['available_time'] ?? ''; ?>" required><br><br>

        <button type="submit"><?php echo $doctor ? 'Update' : 'Add'; ?> Availability</button>
    </form>

    <h3>Existing Doctor Availability</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Doctor Name</th>
            <th>Specialty</th>
            <th>Available Days</th>
            <th>Available Time</th>
            <th>Branch</th>
            <th>Action</th>
        </tr>
        <?php
        
        $result = mysqli_query($conn, "SELECT * FROM doctor_availability");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['doctor_name']}</td>
                    <td>{$row['specialty']}</td>
                    <td>{$row['available_days']}</td>
                    <td>{$row['available_time']}</td>
                    <td>{$row['branch']}</td>
                    <td><a href='doctor_availability.php?id={$row['id']}'>Edit</a> | 
                        <a href='doctor_availability.php?delete_id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete?\")'>Delete</a>
                    </td>
                </tr>";
        }
        ?>
    </table>
</body>
</html>
