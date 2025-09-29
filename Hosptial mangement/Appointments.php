<?php
session_start();
if (!isset($_SESSION['Accountid']) || !isset($_SESSION['clearance'])) {
    header("Location: http://localhost/Hosptial%20mangement/");
    exit;
}

$accountID = $_SESSION['Accountid'];
$clearance = $_SESSION['clearance'];
$userID = null; // Variable to store DoctorID or PatientID

// Database connection (SQLite)
$databasePath = "C:/xampp/htdocs/Hosptial mangement/Hospital.db";

try {
    $pdo = new PDO("sqlite:" . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Query to get the corresponding ID based on clearance level
    $stmt = $pdo->prepare("SELECT DoctorID, PatientID FROM Account_info WHERE AccountID = ?");
    $stmt->execute([$accountID]);
    $result = $stmt->fetch();

    if ($result) {
        if ($clearance === "Doctor") {
            $userID = $result['DoctorID'];
        } elseif ($clearance === "Patient") {
            $userID = $result['PatientID'];
        }
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Now $userID holds either the DoctorID (if the user is a doctor) or the PatientID (if the user is a patient)
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Log-in.css">
    <title>Appointments</title>
</head>

<body>
<?php
        include("Arrow.php");
    ?>
<?php

if ($clearance !== "Doctor" && $clearance !== "Patient") {
echo "<a href=http://localhost/Hosptial%20mangement/CreateAppointment.php><button>Create a new appointment</button></a>"; 
}
?>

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
    <center><h1 class="center-n-large-h">Appointments </h1></center>
    <input type="text" id="searchBox" placeholder="Search by Doctor...">
    <input type="text" id="searchBox1" placeholder="Search by Patient...">
    <input type="date" id="searchbox2" placeholder="search by date"> search by date
    <?php 
        $coming = "False";
        // Check if form was submitted and switch between true or false
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['coming'])) {
        $coming = $_POST['coming'] === "True" ? "False" : "True";
        }

    // Render depending on state.
    ?>

    <?php
$db = new SQLite3('Hospital.db');

// Handle delete appointment (before any HTML output)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deleteAppointmentID'])) {
    $deleteAppointmentID = $_POST['deleteAppointmentID'];

    try {
        $deleteStmt = $pdo->prepare("DELETE FROM Appointments WHERE AppointmentID = :appointmentID");
        $deleteStmt->bindValue(':appointmentID', $deleteAppointmentID, PDO::PARAM_INT);
        if ($deleteStmt->execute()) {
            echo "<p class='success-message'>Appointment deleted successfully!</p>";
        } else {
            echo "<p class='error-message'>Error deleting appointment.</p>";
        }
    } catch (PDOException $e) {
        echo "<p class='error-message'>Database error: " . $e->getMessage() . "</p>";
    }
}


if ($clearance === "Doctor") {
    $selectQuery = "SELECT * FROM Appointments WHERE DoctorID = '$userID' ORDER BY Date DESC";
} elseif ($clearance === "Patient") {
    $selectQuery = "SELECT * FROM Appointments WHERE PatientID = '$userID' ORDER BY Date DESC";
} else {
    $selectQuery = "SELECT * FROM Appointments ORDER BY Date DESC";
}

$result = $db->query($selectQuery);
$hasAppointments = false;
$tableRows = "";

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $hasAppointments = true;

    $appointmentID = $row['AppointmentID'];
    $date = $row['Date'];
    $time = $row['Time'];
    $doctorID = $row['DoctorID'];
    $patientID = $row['PatientID'];

    // Lookup doctor/patient names
    if ($clearance === "Doctor") {
        $patientResult = $db->query("SELECT FirstName, LastName FROM Patient WHERE PatientID = '$patientID'");
        $patientData = $patientResult->fetchArray(SQLITE3_ASSOC);
        $patientName = $patientData ? $patientData['FirstName'] . " " . $patientData['LastName'] : "Unknown Patient";
        $doctorName = "You";
    } elseif ($clearance === "Patient") {
        $doctorResult = $db->query("SELECT FirstName, LastName FROM Doctor WHERE DoctorID = '$doctorID'");
        $doctorData = $doctorResult->fetchArray(SQLITE3_ASSOC);
        $doctorName = $doctorData ? "Dr. " . $doctorData['FirstName'] . " " . $doctorData['LastName'] : "Unknown Doctor";
        $patientName = "You";
    } else {
        $doctorResult = $db->query("SELECT FirstName, LastName FROM Doctor WHERE DoctorID = '$doctorID'");
        $doctorData = $doctorResult->fetchArray(SQLITE3_ASSOC);
        $doctorName = $doctorData ? "Dr. " . $doctorData['FirstName'] . " " . $doctorData['LastName'] : "Unknown Doctor";

        $patientResult = $db->query("SELECT FirstName, LastName FROM Patient WHERE PatientID = '$patientID'");
        $patientData = $patientResult->fetchArray(SQLITE3_ASSOC);
        $patientName = $patientData ? $patientData['FirstName'] . " " . $patientData['LastName'] : "Unknown Patient";
    }

    $tableRows .= "<tr>
        <td>$date</td>
        <td>$time</td>
        <td class='doctor-name'>$doctorName</td>
        <td class='patient-name'>$patientName</td>";

    if ($clearance !== "Doctor" && $clearance !== "Patient") {
        $tableRows .= "<td>
            <button onclick=\"handleUpdate('$appointmentID', '$date', '$time', '$doctorID', '$patientID')\">Update</button>
            <form action='' method='post' style='display:inline;'>
            <input type='hidden' name='deleteAppointmentID' value='$appointmentID'>
            <button type='submit'>Delete</button>
            </form>

        </td>";
    }

    $tableRows .= "</tr>";
}

if ($hasAppointments) {
    echo "<table border='1' id='appointmentTable'>
        <thead>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Doctor</th>
            <th>Patient</th>";
    if ($clearance !== "Doctor" && $clearance !== "Patient") {
        echo "<th>Actions</th>";
    }
    echo "</tr>
        </thead>
        <tbody>";
    echo $tableRows;
    echo "</tbody></table>";
} else {
    echo "<p style='text-align:center;'>You have no upcoming appointments!</p>";
}
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const doctorSearch = document.getElementById('searchBox');
    const patientSearch = document.getElementById('searchBox1');
    const dateSearch = document.getElementById('searchbox2');
    const ComingSearch = document.getElementById('Coming')
    const rows = document.querySelectorAll('#appointmentTable tbody tr');

    function filterRows() {
        const doctorQuery = doctorSearch.value.toLowerCase();
        const patientQuery = patientSearch.value.toLowerCase();
        const dateQuery = dateSearch.value; 

        rows.forEach(row => {
            const doctorCell = row.querySelector('.doctor-name').textContent.toLowerCase();
            const patientCell = row.querySelector('.patient-name').textContent.toLowerCase();
            const dateCell = row.cells[0].textContent; 

            const doctorMatch = doctorCell.includes(doctorQuery);
            const patientMatch = patientCell.includes(patientQuery);
            const dateMatch = !dateQuery || dateCell === dateQuery;

            const show = doctorMatch && patientMatch && dateMatch;
            row.style.display = show ? '' : 'none';
        });
    }

    doctorSearch.addEventListener('input', filterRows);
    patientSearch.addEventListener('input', filterRows);
    dateSearch.addEventListener('input', filterRows);


    // code for the "upcomng appointments" button's query. Specifically just meant to display appointments that are dated after today.
    ComingSearch.addEventListener('click', () => {
        const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD
        rows.forEach(row => {
            const dateCell = row.cells[0].textContent; 
            if (dateCell >= today) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>

</body>

</html>