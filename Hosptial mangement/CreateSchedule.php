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
    <title>Create a schedule</title>
</head>

<body>
<?php
    include("Arrow.php");
?>

<a href="Schedule.php"><button> Return to list of Schedules</button></a>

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

    <?php
    $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
    foreach ($days as $day) {
        echo "<label for=\"$day\">$day Schedule:</label>";
        echo "<input type=\"text\" id=\"$day\" name=\"$day\" placeholder=\"e.g. 09:00 - 17:00 or Off\" required><br><br>";
    }
    ?>

    <button type="submit">Submit Schedule</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['DoctorID'])) {
    $doctorID = htmlspecialchars($_POST['DoctorID']);
    $schedule = [];
    foreach ($days as $day) {
        $schedule[$day] = htmlspecialchars($_POST[$day]);
    }

    $stmt = $db->prepare("INSERT INTO Shedule (DoctorID, Monday, Tuesday, Wednesday, Thursday, Friday, Saturday, Sunday)
                          VALUES (:doctorID, :mon, :tue, :wed, :thu, :fri, :sat, :sun)");
    $stmt->bindValue(':doctorID', $doctorID);
    $stmt->bindValue(':mon', $schedule["Monday"]);
    $stmt->bindValue(':tue', $schedule["Tuesday"]);
    $stmt->bindValue(':wed', $schedule["Wednesday"]);
    $stmt->bindValue(':thu', $schedule["Thursday"]);
    $stmt->bindValue(':fri', $schedule["Friday"]);
    $stmt->bindValue(':sat', $schedule["Saturday"]);
    $stmt->bindValue(':sun', $schedule["Sunday"]);
    $stmt->execute();

    
    // Confirmation message
    echo "<div class='confirmation'>";
    echo "<p><strong>Schedule created successfully!</strong></p>";
    echo "</div>";


}
?>


</body>

</html>