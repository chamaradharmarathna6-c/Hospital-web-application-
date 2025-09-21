<?php

include '../../config.php';

include '../../db/connection.php';

session_start();

if (isset($_SESSION['staff_username'])) {
    header("location: http://localhost/care-hospital/staff/index.php");
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username  = empty($_POST['username']) ? "" : $_POST['username'];
    $password  = empty($_POST['password']) ? "" : $_POST['password'];

    $query = "SELECT * FROM admin_staff  WHERE username = '$username'";
    if ($result = mysqli_query($conn, $query)) {
        if (mysqli_num_rows($result) > 0) {
            while ($record = mysqli_fetch_assoc($result)) {
                if ($record['password'] == $password) {
                    $_SESSION['staff_username'] = $username;
                    header("location: http://localhost/care-hospital/staff/index.php");
                } else {
                    echo "<script>alert('Wrong password!');</script>";
                }
            }
        } else {
            echo "<script>alert('Incorrect username!');</script>";
        }
    }
}

mysqli_close($conn);

?>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,intial-scale=1.0">
    <title>staff Login form</title>
    <link rel="stylesheet" href="login.css?version=<?= $version; ?>">
</head>

<body>
    <br>
    <h1>
        <center>Care Compass Hospitals</center>
    </h1>
    <form class="form" method="POST">
        <h1>STAFF LOGIN</h1>

        <p id="userMessage" style="color: white; font-weight: bold; text-align: center;"></p>
        <input type="text" name="username" class="box" placeholder="staff member username" required>
        <input type="password" name="password" class="box" placeholder="Enter password" required>
        <input type="submit" value="Login" id="submit">

    </form>
</body>

</html>