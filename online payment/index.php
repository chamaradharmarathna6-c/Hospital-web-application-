<?php
include '../config.php';
include '../db/connection.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $patient_id = empty($_POST['patient_id']) ? "" : $_POST['patient_id'];
    $patient_name = empty($_POST['patient_name']) ? "" : $_POST['patient_name'];
    $payment_category = empty($_POST['payment_category']) ? "" : $_POST['payment_category'];
    $amount = empty($_POST['amount']) ? "" : $_POST['amount'];
    $payer_name = empty($_POST['payer_name']) ? "" : $_POST['payer_name'];
    $nic = empty($_POST['nic']) ? "" : $_POST['nic'];
    $contact= empty($_POST['contact']) ? "" : $_POST['contact'];
    $email= empty($_POST['email']) ? "" : $_POST['email'];
    $bank_name= empty($_POST['bank_name']) ? "" : $_POST['bank_name'];
    $Account_number= empty($_POST['Account_number']) ? "" : $_POST['Account_number'];
    $payment_type= empty($_POST['payment_type']) ? "" : $_POST['payment_type'];
    

    $sql = "INSERT INTO payments (patient_id,patient_name,payment_category,amount,payer_name,nic,contact,email,bank_name,Account_number,payment_type) 
    VALUES ('$patient_id','$patient_name','$payment_category', '$amount', '$payer_name','$nic','$contact','$email','$bank_name','$Account_number','$payment_type')";
    $rec = mysqli_query($conn, $sql);

    if ($rec) {
        echo "<script>alert('Your payment is successful');</script>";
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
    <title>Payment Form</title>
    <link rel="stylesheet" href="online payment.css?version=<?= $version; ?>">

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
        <h1>payment portal</h1>
        <br>
        <h2>Patient Information</h2>
        <form method="POST">
            <label for="invoice">PatientID</label>
            <input type="text" id="invoice" name="patient_id" placeholder="PatientID">

            <label for="patient">Patient Name</label>
            <input type="text" id="patient" name="patient_name" placeholder="Patient Name">

            <label for="category">Select the Payment Category</label>
            <select id="category" name="payment_category">
                <option value="" disabled selected>Select the Payment Category</option>
                <option value="Lab receipt">Lab receipt</option>
                <option value="pharmacy bill">pharmacy bill</option>
                <option value="Discharge">Discharge</option>
            </select>

           <label for="amount">Amount</label>
            <input type="text" id="amount" name="amount" placeholder="Amount">
            <h2>Payer Information</h2>
            <label for="payer">Payer Name</label>
            <input type="text" id="payer" name="payer_name" placeholder="Payer Name">

            <label for="nic">NIC</label>
            <input type="text" id="nic" name="nic" placeholder="NIC">

            <label for="contact">Contact No.</label>
            <input type="text" id="contact" name="contact" placeholder="Contact No.">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Email">

            <label for="email">Bank name</label>
            <input type="name" id="name" name="bank_name" placeholder="Bank name">

            <label for="email">Account number</label>
            <input type="name" id="name" name="Account_number" placeholder="Account number">

            <label>Payment Type</label>
            <div class="payment-options">
                <input type="radio" id="visa" name="payment_type" value="visa">
                <label for="visa">Visa</label>

                <input type="radio" id="mastercard" name="payment_type" value="mastercard">
                <label for="mastercard">MasterCard</label>
            </div>

            <div class="checkbox-container">
                <input type="checkbox" id="terms" name="terms">
                <label for="terms">I Agree <a href="#">Terms of Use</a></label>
            </div>

            <button type="submit">PAY NOW</button>
        </form>
    </div>
</body>

</html>