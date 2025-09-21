<?php

include '../config.php';
include '../db/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $procedure_section = empty($_POST['procedure_section']) ? "" : $_POST['procedure_section'];
    $doctor = empty($_POST['doctor']) ? "" : $_POST['doctor'];
    $pharmacy = empty($_POST['pharmacy']) ? "" : $_POST['pharmacy'];
    $medication = empty($_POST['medication']) ? "" : $_POST['medication'];
    $appointment = empty($_POST['appointment']) ? "" : $_POST['appointment'];
    $info = empty($_POST['info']) ? "" : $_POST['info'];
    $courtesy = empty($_POST['courtesy']) ? "" : $_POST['courtesy'];
    $professionalism = empty($_POST['professionalism']) ? "" : $_POST['professionalism'];
    $facilities = empty($_POST['facilities']) ? "" : $_POST['facilities'];
    $quality_of_care = empty($_POST['quality_of_care']) ? "" : $_POST['quality_of_care'];
    $facilities = empty($_POST['facilities']) ? "" : $_POST['facilities'];
    $branch = empty($_POST['branch']) ? "" : $_POST['branch'];


    $sql = "INSERT INTO hospital_feedback (procedure_section, doctor, pharmacy, medication, appointment, info, courtesy, professionalism, facilities, quality_of_care,branch) 
            VALUES ('$procedure_section', '$doctor', '$pharmacy', '$medication', '$appointment', '$info', '$courtesy', '$professionalism', '$facilities', '$quality_of_care','$branch' )";

    $rec = mysqli_query($conn, $sql);

    if ($rec) {
        echo "<script>alert('Your Feedback have been added successfully');</script>";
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
    <title>Patient Feedback Form</title>
    <link rel="stylesheet" href="feedback.css?version=<?= $version; ?>">
</head>

<body>

<div class="navbar">
  <div class="logo"><span class="blue-text">Care Compass Hospital</div>
  <br><br><br><br>
  <ul>
    <li><a href="../home/index.php"><u>Home</u></a></li>
    <li><a href="../About us/index.php"><u>About us</u></a></li>
    <li id="active"><a href="../feedback/index.php"><u>feedback</u></a></li>
    <li><a href="../services/index.php"><u>Services</u></a></li>
    <li><a id="call" href="../emergency/index.php"><b>EMERGENCY CONTACT </b></a></li>
  </ul>
  </div>
 <div class="feedback-form">
        <h1>Feedback and reviews</h1>
        <br><br>
        <form method="POST">

            <div class="form-group">
                <label for="procedure_section">In which section of the hospital did you have the procedure?</label>
                <input type="text" id="procedure-section" name="procedure_section">
            </div>

            <div class="branch">
            <label for="branch">Select the hospital branch:</label>
            <select id="branch" name="branch" required>
                <option value=""> Select the Branch </option>
                <option value="Kandy">Kandy</option>
                <option value="Colombo">Colombo</option>
                <option value="Kurunegala">Kurunegala</option>
            </select>
        </div>

            <h2>Please rate your experience with the following aspects of your visit:</h2>
            <table>
                <tr>
                    <th></th>
                    <th>Very Good</th>
                    <th>Good</th>
                    <th>Fair</th>
                    <th>Poor</th>
                    <th>Very Poor</th>
                </tr>
                
                <tr>
                    <td>Consultant doctor:</td>
                    <td><input type="radio" name="doctor" value="Very Good"></td>
                    <td><input type="radio" name="doctor" value="Good"></td>
                    <td><input type="radio" name="doctor" value="Fair"></td>
                    <td><input type="radio" name="doctor" value="Poor"></td>
                    <td><input type="radio" name="doctor" value="Very Poor"></td>
                </tr>
                <tr>
                    <td>Pharmacy:</td>
                    <td><input type="radio" name="pharmacy" value="Very Good"></td>
                    <td><input type="radio" name="pharmacy" value="Good"></td>
                    <td><input type="radio" name="pharmacy" value="Fair"></td>
                    <td><input type="radio" name="pharmacy" value="Poor"></td>
                    <td><input type="radio" name="pharmacy" value="Very Poor"></td>
                </tr>
                <tr>
                    <td>Timely medication & care:</td>
                    <td><input type="radio" name="medication" value="Very Good"></td>
                    <td><input type="radio" name="medication" value="Good"></td>
                    <td><input type="radio" name="medication" value="Fair"></td>
                    <td><input type="radio" name="medication" value="Poor"></td>
                    <td><input type="radio" name="medication" value="Very Poor"></td>
                </tr>
            </table>

            <h2>Please rate your experience with the following aspects of appointment & registration:</h2>
            <table>
                <tr>
                    <th></th>
                    <th>Very Good</th>
                    <th>Good</th>
                    <th>Fair</th>
                    <th>Poor</th>
                    <th>Very Poor</th>
                </tr>
                <tr>
                    <td>Ease of getting an appointment:</td>
                    <td><input type="radio" name="appointment" value="Very Good"></td>
                    <td><input type="radio" name="appointment" value="Good"></td>
                    <td><input type="radio" name="appointment" value="Fair"></td>
                    <td><input type="radio" name="appointment" value="Poor"></td>
                    <td><input type="radio" name="appointment" value="Very Poor"></td>
                </tr>
                <tr>
                    <td>Information regarding doctor:</td>
                    <td><input type="radio" name="info" value="Very Good"></td>
                    <td><input type="radio" name="info" value="Good"></td>
                    <td><input type="radio" name="info" value="Fair"></td>
                    <td><input type="radio" name="info" value="Poor"></td>
                    <td><input type="radio" name="info" value="Very Poor"></td>
                </tr>
                <tr>
                    <td>Warmth & courtesy at registration desk:</td>
                    <td><input type="radio" name="courtesy" value="Very Good"></td>
                    <td><input type="radio" name="courtesy" value="Good"></td>
                    <td><input type="radio" name="courtesy" value="Fair"></td>
                    <td><input type="radio" name="courtesy" value="Poor"></td>
                    <td><input type="radio" name="courtesy" value="Very Poor"></td>
                </tr>
            </table>
            <h2>Please rate your experience with the following aspects of appointment & registration:</h2>
            <table>
                <tr>
                    <th></th>
                    <th>Very Good</th>
                    <th>Good</th>
                    <th>Fair</th>
                    <th>Poor</th>
                    <th>Very Poor</th>
                </tr>
                <tr>
                    <td> How would you rate the professionalism of our staff?</td>
                    <td><input type="radio" name="professionalism" value="Very Good"></td>
                    <td><input type="radio" name="professionalism" value="Good"></td>
                    <td><input type="radio" name="professionalism" value="Fair"></td>
                    <td><input type="radio" name="professionalism" value="Poor"></td>
                    <td><input type="radio" name="professionalism" value="Very Poor"></td>
                </tr>
                <tr>
                    <td> How would you rate the facilities provided?</td>
                    <td><input type="radio" name="facilities" value="Very Good"></td>
                    <td><input type="radio" name="facilities" value="Good"></td>
                    <td><input type="radio" name="facilities" value="Fair"></td>
                    <td><input type="radio" name="facilities" value="Poor"></td>
                    <td><input type="radio" name="facilities" value="Very Poor"></td>
                </tr>
                <tr>
                    <td>How would you rate the quality of care you received?</td>
                    <td><input type="radio" name="quality_of_care" value="Very Good"></td>
                    <td><input type="radio" name="quality_of_care" value="Good"></td>
                    <td><input type="radio" name="quality_of_care" value="Fair"></td>
                    <td><input type="radio" name="quality_of_care" value="Poor"></td>
                    <td><input type="radio" name="quality_of_care" value="Very Poor"></td>
                </tr>
            </table>
            <br>

            <div class="submit">
                <button type="submit" class="submit button">submit</button>
            </div>
        </form>
    </div>
    <footer>
            <center>
                <p>&copy; 2025 Care Compass Hospitals. All rights reserved.</p>
            </center>
        </footer>
</body>

</html>