<?php
include '../config.php';

include '../db/connection.php';

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    $qualifications = $_POST['qualifications'];
    $email = $_POST['email'];
    $avatar_path = $_POST['avatar_path'];

    $sql = "INSERT INTO staff (name, specialty, qualifications, email, avatar_path) 
            VALUES ('$name', '$specialty', '$qualifications', '$email', '$avatar_path')";

    if ($conn->query($sql) === TRUE) {
        echo "Staff member added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}


if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM staff WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        echo "Staff member deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}


$result = $conn->query("SELECT * FROM staff");
$conn->close(); 
?>

<html>

<head>
    <meta charset="UTF-8">
    <title>Manage Staff</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: dodgerblue;
            margin: 20px;
            font-size: 20px;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 20px;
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

    <h2>Manage Staff Members</h2>

   
    <form method="POST">
        <h3>Add Staff</h3>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="specialty" placeholder="Specialty" required>
        <input type="text" name="qualifications" placeholder="Qualifications" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="avatar_path" placeholder="Avatar Path (image.jpg)" required>
        <button type="submit" name="add">Add Staff</button>
    </form>

   
    <form method="POST">
        <h3>Delete Staff</h3>
        <input type="number" name="id" placeholder="Staff ID" required>
        <button type="submit" name="delete">Delete Staff</button>
    </form>

   
    <h3>Staff Records</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialty</th>
            <th>Qualifications</th>
            <th>Email</th>
            <th>Avatar</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['specialty']) ?></td>
                <td><?= htmlspecialchars($row['qualifications']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><img src="<?= htmlspecialchars($row['avatar_path']) ?>" width="80" height="80" alt="Avatar"></td>
            </tr>
        <?php } ?>
    </table>

</body>

</html>

