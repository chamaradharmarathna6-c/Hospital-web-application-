<?php
include '../config.php';
include '../db/connection.php';

$lab_ref = $_POST['lab_ref'];
$Passcode = $_POST['passcode'];

if (empty($lab_ref) || empty($Passcode )) {
    die("<p>Please fill in all fields. <a href='index.php'>Go back</a></p>");
}

$sql = "SELECT * FROM lab_reports WHERE lab_ref = ? AND passcode = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $lab_ref, $Passcode);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Your login was successful!');</script>";
    while ($row = $result->fetch_assoc()) {
        echo "<p><strong>id:</strong> " . $row['id'] . "</p>";
        echo "<p><strong>doctor_name:</strong> " . $row['doctor_name'] . "</p>";
        echo "<p><strong>test_type:</strong> " . $row['test_type'] . "</p>";
        echo "<p><strong>Results:</strong> " . $row['Results'] . "</p>";
        echo "<p><strong>Recommendations:</strong> " . $row['Recommendations'] . "</p>";
        echo "<p><strong>created_at:</strong> " . $row['created_at'] . "</p>";
        echo "<hr>";
    }
} else {
    echo "<script>alert('Invalid Patient ID or Password. Please try again.'); window.location.href='index.php';</script>";
}
$conn->close();
?>
