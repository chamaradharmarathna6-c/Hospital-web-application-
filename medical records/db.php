<?php
include '../config.php';
include '../db/connection.php';

$patient_id = $_POST['patient_id'];
$user_password = $_POST['password'];

if (empty($patient_id) || empty($user_password)) {
    die("<p>Please fill in all fields. <a href='index.php'>Go back</a></p>");
}
$sql = "SELECT * FROM medical_records WHERE patient_id = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $patient_id, $user_password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Your login was successful!');</script>";
        while ($row = $result->fetch_assoc()) {
        echo "<p><strong>Medical ID:</strong> " . $row['medical_id'] . "</p>";
        echo "<p><strong>Doctor Name:</strong> " . $row['doctor_name'] . "</p>";
        echo "<p><strong>Specialty:</strong> " . $row['specialty'] . "</p>";
        echo "<p><strong>Record:</strong> " . $row['record'] . "</p>";
        echo "<hr>";
    }
} else {
    echo "<script>alert('Invalid Patient ID or Password. Please try again.'); window.location.href='index.php';</script>";
}

$conn->close();
?>
