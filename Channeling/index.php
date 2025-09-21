<?php
include '../config.php';
include '../db/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $nic = $_POST['nic'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $doctor = $_POST['doctor'];
    $consultation_type = $_POST['consultation-type'];
    $branch = $_POST['branch'];
    $reason = $_POST['reason'];
    $bank_name = $_POST['bank_name'];
    $account_number = $_POST['account_number'];
    $payment_method = $_POST['payment-method'];

 $sql = "INSERT INTO e_channeling (fullname, dob, gender, nic, contact, email, address, doctor,consultation_type,branch, reason,bank_name,account_number, payment_method)
            VALUES ('$fullname', '$dob', '$gender', '$nic', '$contact', '$email', '$address', '$doctor','$consultation_type','$branch', '$reason','$bank_name','$account_number', '$payment_method')";

    $rec = mysqli_query($conn, $sql);

    if ($rec) {
        echo "<script>alert('Your details have been added successfully');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }

    mysqli_close($conn);
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Channeling Form</title>
    <link rel="stylesheet" href="channeling.css?version=<?= $version; ?>">
    <script src="channeling.js"></script>
</head>

<body>
  <div class="navbar">
        <div class="logo"><span class="blue-text">Care Compass Hospital</div>
        <br><br><br><br>
        <ul>
            <li><a href="../home/index.php"><u>Home</u></a></li>
            <li><a href="../About us/index.php"><u>About us</u></a></li>
            <li><a href="../feedback/index.php"><u>feedback</u></a></li>
            <li><a href="../services/index.php"><u>Services</u></a></li>
            <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
        </ul>
    </div>
<div class="form-container">
        <h2><b>Care Compass E-Channeling</b></h2>
        <form action="#" method="POST">
            <br><br>
            <section class="form-section">
                <h3>Patient Information</h3>
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required><br><br>
                <label for="dob">Date of Birth:</label>
                <input type="date" id="dob" name="dob" required> <br><br>
                <label>Gender:</label>
                <label for="male">Male</label>
                <input type="radio" id="male" name="gender" value="male">
                <label for="female">Female</label>
                <input type="radio" id="female" name="gender" value="female">
                <label for="other">Other</label>
                <input type="radio" id="other" name="gender" value="other"><br><br>
                <label for="nic">NIC/ID Number:</label>
                <input type="text" id="nic" name="nic" required>
                <br><br>
                <label for="contact">Contact Number:</label>
                <input type="text" id="contact" name="contact" required><br><br>
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" required>
                <br><br>
                <label for="address">Address:</label>
                <textarea id="address" name="address" required></textarea><br><br>
            </section>
            <br><br>

            <section class="form-section">
                <h3>Doctor/Consultation Information</h3>
                <label for="doctor">Select Doctor:</label>
                <select id="doctor" name="doctor">
                    <option value="" data-specialty="" data-price="">Select your Doctor</option>
                    <option value="1" data-specialty="Cardiologist" data-price="5000">Dr. Kamal Silva (Cardiologist)</option>
                    <option value="2" data-specialty="Neurologist" data-price="6000">Dr. Ajith de Alwis (Neurologist)</option>
                    <option value="3" data-specialty="Pulmonologist" data-price="5500">Dr. (Ms) Waruni Ranasinghe (Pulmonologist)</option>
                    <option value="4" data-specialty="General Surgeon" data-price="3500">Dr. Dianna Perera (General Surgeon)</option>
                    <option value="5" data-specialty="Endocrinologist" data-price="6500">Prof. Hansamali Ekanayaka (Endocrinologist)</option>
                    <option value="6" data-specialty="Pediatrician" data-price="4500">Dr. Renuka Silva (Pediatrician)</option>
                    <option value="7" data-specialty="Nephrologist" data-price="3000">Prof. (Ms) Dilushi Wijayaratne (Nephrologist)</option>
                    <option value="8" data-specialty="Psychiatrist" data-price="5200">Dr. Sameera Wijewikrama (Psychiatrist)</option>
                    <option value="9" data-specialty="Eye Surgeon" data-price="7200">Dr. Amith Dharmarathna (Eye Surgeon)</option>
                    <option value="10" data-specialty="Pediatrics" data-price="5200">dr(ms)Thiraji Mendis(Pediatrics)</option>
                </select>
                <br><br>

                <p><strong>Specialty:</strong> <span id="specialtyDisplay">-----</p>
                <p><strong>Consultation Fee:</strong> Rs. <span id="priceDisplay">----</p>
                <br><br>
                <section class="form-section">
                    <h3>Appointment Type</h3>
                    <label for="consultation-type">Consultation Type:</label>
                    <select id="consultation-type" name="consultation-type">
                        <option value="">select Consultation Type</option>
                        <option value="in-person">In-person</option>
                        <option value="online">Online</option>
                        <option value="Telemedicine">Telemedicine</option>
                    </select>
                    <br><br>

                    <label for="branch">Branch:</label>
                    <select id="branch" name="branch">
                        <option value="branch">select your branch</option>
                        <option value="colombo">colombo</option>
                        <option value="kandy">kandy</option>
                        <option value="Kurunegala">Kurunegala</option>
                    </select><br><br>

                    <label for="reason">Reason for Consultation:</label>
                    <textarea id="reason" name="reason" required></textarea>
                </section>

                <br><br>
                <section class="form-section">
                    <h3>Payment Information</h3>
                    <label for="payment-method">Payment Method:</label>
                    <br>
                    <label for="bank_name">Bank name:</label>
                    <input type="bank_name" id="bank_name" name="bank_name">
                    <label for="account_number">Account number:</label>
                    <input type="account_number" id="account_number" name="account_number">
                    <label for="credit-card">Credit/Debit Card</label>
                    <input type="radio" id="online-payment" name="payment-method" value="online">
                    <label for="cash">Cash on Arrival</label>
                    <input type="radio" id="cash" name="payment-method" value="cash">
                </section>
                <br><br>
               <section class="form-section"> </section>
               <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>
</body>
</html>