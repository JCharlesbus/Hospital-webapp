<?php
session_start();
if (!isset($_SESSION['Accountid']) || $_SESSION['clearance'] !== "Patient") {
    // Redirect back to login page if no session is found or clearance is wrong
    header("Location: http://localhost/Hosptial%20mangement/");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Log-in.css">
    <title>Patient page</title>
</head>

<body>
<?php
        include("Arrow.php");
    ?>
    <center><h1 class="center-n-large-h">Welcome back.</h1></center>

<div class="row">
<div class="gallery">
<a target="_blank" href="http://localhost/Hosptial%20mangement/Appointments.php">
<img src="Appointments.jpg" alt="stock image for appointments" width="600" height="400">
  </a>
  <div class="desc">Appointments</div>
</div>

<div class="gallery">
<a target="_blank" href="http://localhost/Hosptial%20mangement/Patient%20details.php">
<img src="Patient.jpg" alt="Stock image of patents" width="600" height="400">
  </a>
  <div class="desc">Personal info</div>
</div>

<div class="gallery">
<a target="_blank" href="http://localhost/Hosptial%20mangement/Medical%20records.php">
<img src="Medical records.jpg" alt="Stock image for medical records" width="600" height="400">
  </a>
  <div class="desc">Medical records</div>
</div>
</div>

</body>

</html>