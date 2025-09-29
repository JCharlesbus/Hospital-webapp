<?php
session_start();
if (!isset($_SESSION['Accountid']) || $_SESSION['clearance'] !== "Admin") {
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
    <title>Admin page</title>
</head>

<body>
<?php
        include("Arrow.php");
    ?>
    <center><h1 class="center-n-large-h">Welcome, Admin</h1></center>

<div class="row">
<div class="gallery">
  <a target="_blank" href="http://localhost/Hosptial%20mangement/Account info.php">
    <img src="accountinfo.jpg" alt="stock image of account info" width="400" height="260">
  </a>
  <div class="desc">Account info</div>
</div>

<div class="gallery">
<a target="_blank" href="http://localhost/Hosptial%20mangement/Appointments.php">
<img src="Appointments.jpg" alt="stock image for appointments" width="400" height="260">
  </a>
  <div class="desc">Appointments</div>
</div>

<div class="gallery">
<a target="_blank" href="http://localhost/Hosptial%20mangement/schedule.php">
<img src="Schedule.jpg" alt="Stock image of schedule" width="400" height="260">
  </a>
  <div class="desc">Schedule</div>
</div>

<div class="gallery">
  <a target="_blank" href="Doctors List.php">
    <img src="Doctor.jpg" alt="Doctor stock image"width="400" height="260">
  </a>
  <div class="desc">Doctors</div>
</div>

<div class="gallery">
<a target="_blank" href="http://localhost/Hosptial%20mangement/Patient%20details.php">
<img src="Patient.jpg" alt="Stock image of patents" width="400" height="260">
<div class="desc">Patients</div>
  </a>
</div>
</div>

</body>

</html>