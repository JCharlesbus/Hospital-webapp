<?php
session_start();
if (!isset($_SESSION['Accountid']) || $_SESSION['clearance'] !== "Doctor") {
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
    <title>Create a test record</title>
</head>

<body>
<?php
    include("Arrow.php");
?>

<a href="Medical records.php"><button> Return to medical record</button></a>

<form action="" method="post">
    <label for="DoctorID">Select Doctor:</label>
    <select name="DoctorID" id="DoctorID" required>
        <option value="">-- Select a Doctor --</option>
        <?php
        $db = new SQLite3('Hospital.db');
        $doctorQuery = $db->query("SELECT DoctorID, FirstName, LastName FROM Doctor");
        while ($row = $doctorQuery->fetchArray(SQLITE3_ASSOC)) {
            $docID = $row['DoctorID'];
            $firstName = htmlspecialchars($row['FirstName']);
            $lastName = htmlspecialchars($row['LastName']);
            echo "<option value=\"$docID\">$docID - $firstName $lastName</option>";
        }
        ?>
    </select><br><br>

    <label for="PatientID">Select Patient:</label>
    <select name="PatientID" id="PatientID" required>
        <option value="">-- Select a Patient --</option>
        <?php
        $patientQuery = $db->query("SELECT PatientID, FirstName, LastName FROM Patient");
        while ($row = $patientQuery->fetchArray(SQLITE3_ASSOC)) {
            $patID = $row['PatientID'];
            $firstName = htmlspecialchars($row['FirstName']);
            $lastName = htmlspecialchars($row['LastName']);
            echo "<option value=\"$patID\">$patID - $firstName $lastName</option>";
        }
        ?>
    </select><br><br>

    <label for="Test">Test Name:</label>
    <input type="text" name="Test" id="Test" required><br><br>

    <label for="Result">Test Result:</label>
    <input type="text" name="Result" id="Result" required><br><br>

    <label for="Date">Date:</label>
    <input type="date" name="Date" id="Date" required><br><br>

    </select><br><br>

    <button type="submit">Submit Medical History</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['DoctorID'], $_POST['PatientID'], $_POST['Test'], $_POST['Result'], $_POST['Date'])) {
    $doctorID = (int) $_POST['DoctorID'];
    $patientID = (int) $_POST['PatientID'];
    $test = htmlspecialchars($_POST['Test']);
    $result = htmlspecialchars($_POST['Result']);
    $date = htmlspecialchars($_POST['Date']);

    // Prepare insert statement
    $stmt = $db->prepare("INSERT INTO Medical_history (Test, Result, Date, DoctorID, PatientID)
                          VALUES (:test, :result, :date, :doctorID, :patientID)");
    $stmt->bindValue(':test', $test, SQLITE3_TEXT);
    $stmt->bindValue(':result', $result, SQLITE3_TEXT);
    $stmt->bindValue(':date', $date, SQLITE3_TEXT);
    $stmt->bindValue(':doctorID', $doctorID, SQLITE3_INTEGER);
    $stmt->bindValue(':patientID', $patientID, SQLITE3_INTEGER);
    $stmt->execute();

    // Confirmation message
    echo "<div class='confirmation'>";
    echo "<p><strong>Medical history record added successfully!</strong></p>";
    echo "</div>";

}
?>



</body>

</html>