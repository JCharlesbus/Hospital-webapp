<?php
session_start();
if (!isset($_SESSION['Accountid']) || 
    ($_SESSION['clearance'] !== "Admin" && $_SESSION['clearance'] !== "Recepionist")) {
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
    <title>Create an appointment</title>
</head>

<body>
<?php
    include("Arrow.php");
?>

<a href="Appointments.php"><button> Return to list of appointments</button></a>

<?php 
$db = new SQLite3('Hospital.db');
$doctorResults = $db->query("SELECT DoctorID, FirstName, LastName FROM Doctor");
$patientResults = $db->query("SELECT PatientID, FirstName, LastName FROM Patient");
echo '
<form action="" method="post">


    <label for="Doctor">Select Doctor:</label>
    <select name="DoctorID" id="Doctor" required>
        <option value="">-- Select a Doctor --</option>';

while ($row = $doctorResults->fetchArray(SQLITE3_ASSOC)) {
    $doctorID = $row['DoctorID'];
    $firstName = htmlspecialchars($row['FirstName']);
    $lastName = htmlspecialchars($row['LastName']);
    echo "<option value=\"$doctorID\">$doctorID - $firstName $lastName</option>";
}

echo '
    </select>

    <label for="Patient">Select Patient:</label>
    <select name="PatientID" id="Patient" required>
        <option value="">-- Select a Patient --</option>';

while ($row = $patientResults->fetchArray(SQLITE3_ASSOC)) {
    $patientID = $row['PatientID'];
    $firstName = htmlspecialchars($row['FirstName']);
    $lastName = htmlspecialchars($row['LastName']);
    echo "<option value=\"$patientID\">$patientID - $firstName $lastName</option>";
}

echo '
    </select>

    <label for="Date">Select Date:</label>
    <input type="date" name="Date" id="Date" required>

    <label for="Time">Select Time:</label>
    <input type="time" name="Time" id="Time" required>

    <button type="submit">Book Appointment</button>
</form>';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['DoctorID'], $_POST['PatientID'], $_POST['Date'], $_POST['Time'])) {
    $doctorID = htmlspecialchars($_POST['DoctorID']);
    $patientID = htmlspecialchars($_POST['PatientID']);
    $date = htmlspecialchars($_POST['Date']);
    $time = htmlspecialchars($_POST['Time']);

    $stmt = $db->prepare("INSERT INTO Appointments (Date, Time, DoctorID, PatientID) 
                          VALUES (:date, :time, :doctorID, :patientID)");
    $stmt->bindValue(':date', $date);
    $stmt->bindValue(':time', $time);
    $stmt->bindValue(':doctorID', $doctorID);
    $stmt->bindValue(':patientID', $patientID);
    $stmt->execute();

        
    // Confirmation message
    echo "<div class='confirmation'>";
    echo "<p><strong>New booking confirmed!</strong></p>";
    echo "</div>";

    
    // Auto-refresh after 5 seconds
    echo "<script>
            setTimeout(function(){
                window.location.reload();
            }, 5000);
          </script>";
}


?>


</body>

</html>