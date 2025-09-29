<?php
session_start();
if (!isset($_SESSION['Accountid']) || !in_array($_SESSION['clearance'], ['Doctor', 'Receptionist', 'Admin'])) {
    header("Location: http://localhost/Hosptial%20mangement/");
    exit;
}

$accountID = $_SESSION['Accountid'];
$clearance = $_SESSION['clearance'];
$userID = null;

$databasePath = "C:/xampp/htdocs/Hosptial mangement/Hospital.db";

try {
    $pdo = new PDO("sqlite:" . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("SELECT DoctorID, PatientID FROM Account_info WHERE AccountID = ?");
    $stmt->execute([$accountID]);
    $result = $stmt->fetch();
    $userID = $result['DoctorID'];

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Log-in.css">
    <title>Schedule</title>
    <script>
    function handleUpdate(scheduleID, monday, tuesday, wednesday, thursday, friday, saturday, sunday) {
        // Prompt user for new schedule inputs
        const newMonday = prompt("Enter Monday schedule:", monday);
        const newTuesday = prompt("Enter Tuesday schedule:", tuesday);
        const newWednesday = prompt("Enter Wednesday schedule:", wednesday);
        const newThursday = prompt("Enter Thursday schedule:", thursday);
        const newFriday = prompt("Enter Friday schedule:", friday);
        const newSaturday = prompt("Enter Saturday schedule:", saturday);
        const newSunday = prompt("Enter Sunday schedule:", sunday);

        // Cancel if any input is null (cancelled)
        if (
            newMonday === null || newTuesday === null || newWednesday === null ||
            newThursday === null || newFriday === null || newSaturday === null || newSunday === null
        ) {
            alert("Update cancelled.");
            return;
        }

        // Create and submit form with updated values
        const form = document.createElement("form");
        form.method = "POST";

        form.innerHTML = `
            <input type="hidden" name="updateScheduleID" value="${scheduleID}">
            <input type="hidden" name="monday" value="${newMonday}">
            <input type="hidden" name="tuesday" value="${newTuesday}">
            <input type="hidden" name="wednesday" value="${newWednesday}">
            <input type="hidden" name="thursday" value="${newThursday}">
            <input type="hidden" name="friday" value="${newFriday}">
            <input type="hidden" name="saturday" value="${newSaturday}">
            <input type="hidden" name="sunday" value="${newSunday}">
        `;

        document.body.appendChild(form);
        form.submit();
    }
</script>
</head>
<body>

<?php include("Arrow.php"); ?>

<?php

if ($clearance !== "Doctor" && $clearance !== "Patient") {
echo "<a href=http://localhost/Hosptial%20mangement/CreateSchedule.php><button>Create a new schedule</button></a>"; 
}
?>

<center><h1 class="center-n-large-h">Schedule</h1></center>

<?php

if ($clearance == "Admin") {
    echo '<a href="AdminHomepage.php"><button> Return to homepage</button></a>';
} elseif ($clearance == "Recepionist") {
    echo '<a href="ReceptHomepage.php"><button> Return to homepage</button></a>';
} elseif ($clearance == "Doctor") {
    echo '<a href="DocHomepage.php"><button> Return to homepage</button></a>';
} elseif ($clearance == "Patient") {
    echo '<a href="PatHomepage.php"><button> Return to homepage</button></a>';
}

?>

<?php
$db = new SQLite3('Hospital.db');

if ($clearance === "Doctor") {
    $selectQuery = "SELECT * FROM Shedule WHERE DoctorID = '$userID'";
} elseif ($clearance === "patient") {
    die("Access denied.");
} else {
    $selectQuery = "SELECT * FROM Shedule";
}

$result = $db->query($selectQuery);
$hasSchedule = false;
$tableRows = "";

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $hasSchedule = true;

    if ($clearance !== "Doctor") {
        $doctorID = $row['DoctorID'];
        $doctorResult = $db->query("SELECT FirstName, LastName FROM Doctor WHERE DoctorID = '$doctorID'");
        $doctorData = $doctorResult->fetchArray(SQLITE3_ASSOC);
        $doctorName = $doctorData ? "Dr. " . $doctorData['FirstName'] . " " . $doctorData['LastName'] : "Unknown Doctor";
    } else {
        $doctorName = "You";
    }

    $scheduleID = $row['ScheduleID'];
    $monday = $row['Monday'];
    $tuesday = $row['Tuesday'];
    $wednesday = $row['Wednesday'];
    $thursday = $row['Thursday'];
    $friday = $row['Friday'];
    $saturday = $row['Saturday'];
    $sunday = $row['Sunday'];

    $tableRows .= "<tr>
        <td>$doctorName</td>
        <td>$monday</td>
        <td>$tuesday</td>
        <td>$wednesday</td>
        <td>$thursday</td>
        <td>$friday</td>
        <td>$saturday</td>
        <td>$sunday</td>";

    if ($clearance !== "Doctor" && $clearance !== "Patient") {
        $tableRows .= "<td>
            <button onclick=\"handleUpdate('$scheduleID', '$monday', '$tuesday', '$wednesday', '$thursday', '$friday', '$saturday', '$sunday')\">Update</button>
        </td>";
    }

    $tableRows .= "</tr>";
}

if ($hasSchedule) {
    echo "<table border='1'>
        <tr>
            <th>Doctor</th>
            <th>Monday</th>
            <th>Tuesday</th>
            <th>Wednesday</th>
            <th>Thursday</th>
            <th>Friday</th>
            <th>Saturday</th>
            <th>Sunday</th>";

    if ($clearance !== "Doctor") {
        echo "<th>Actions</th>";
    }

    echo "</tr>";
    echo $tableRows;
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No schedule found.</p>";
}
?>

</body>
</html>
