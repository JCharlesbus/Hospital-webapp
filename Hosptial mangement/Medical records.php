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
    <title>Schedule</title>
</head>

<body>
<?php
    include("Arrow.php");
?>
<center><h1 class="center-n-large-h">Medical Records</h1></center>

<?php

if ($clearance == "Admin") {
    echo '<a href="AdminHomepage.php"><button> Return to homepage</button></a>';
} elseif ($clearance == "Recepionist") {
    echo '<a href="ReceptHomepage.php"><button> Return to homepage</button></a>';
} elseif ($clearance == "Doctor") {
    echo '<a href="DocHomepage.php"><button> Return to homepage</button></a>';
    echo '<a href="CreateTestRecord.php"><button>Create a new record</button></a>';
} elseif ($clearance == "Patient") {
    echo '<a href="PatHomepage.php"><button> Return to homepage</button></a>';
}

?>



<?php 

if ($clearance === "Doctor") {
    echo "<input type='text' id='searchByPatient' placeholder='Search by Patient...'>";
} 

?>
<input type="text" id="searchByTest" placeholder="Search by Test...">
<input type="text" id="searchByResult" placeholder="Search by Result...">
<br><br>





<?php
$db = new SQLite3('Hospital.db');

if ($clearance === "Doctor") {
    $selectQuery = "SELECT * FROM Medical_history WHERE Archived IS NULL  ORDER BY Date DESC";
} elseif ($clearance === "Patient") {
    $selectQuery = "SELECT * FROM Medical_history WHERE PatientID = '$userID'";
} else {
    die("Leave. Now.");
}


$result = $db->query($selectQuery);
$hasHistory = false;
$tableRows = "";

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $hasHistory = true;

    $medicalID = $row['MedicalID'];
    $test = $row['Test'];
    $resultText = $row['Result'];
    $date = $row['Date'];
    $doctorID = $row['DoctorID'];
    $patientID = $row['PatientID'];

    $patientResult = $db->query("SELECT FirstName, LastName FROM Patient WHERE PatientID = '$patientID'");
    $patientData = $patientResult->fetchArray(SQLITE3_ASSOC);
    $patientName = $patientData ? $patientData['FirstName'] . " " . $patientData['LastName'] : "Unknown Patient"; 

    $doctorResult = $db->query("SELECT FirstName, LastName FROM Doctor WHERE DoctorID = '$doctorID'");
    $doctorData = $doctorResult->fetchArray(SQLITE3_ASSOC);
    $doctorName = $doctorData ? "Dr. " . $doctorData['FirstName'] . " " . $doctorData['LastName'] : "Unknown Doctor";

    $tableRows .= "<tr>
        <td>$date</td>
        <td class='test-name'>$test</td>
        <td class='result-text'>$resultText</td>
        <td class='patient-name'>$patientName</td>
        <td>$doctorName</td>";

    $tableRows .= "</tr>";
}

if ($hasHistory) {
    echo "<table border='1' id='medicalTable'>
    <thead>
    <tr>
        <th>Date</th>
        <th>Test</th>
        <th>Result</th>
        <th>patient</th>
        <th>Doctor</th>
        
    </tr>
    </thead>
    <tbody>
    $tableRows
    </tbody>
    </table>";

} else {
    echo "<p style='text-align:center;'>No medical history found.</p>";
}

?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchTest = document.getElementById('searchByTest');
    const searchResult = document.getElementById('searchByResult');
    const searchPatient = document.getElementById('searchByPatient');
    const rows = document.querySelectorAll('#medicalTable tbody tr');

    function filterRows() {
        const testQuery = searchTest ? searchTest.value.toLowerCase() : "";
        const resultQuery = searchResult ? searchResult.value.toLowerCase() : "";
        const patientQuery = searchPatient ? searchPatient.value.toLowerCase() : "";

        rows.forEach(row => {
            const testCell = row.querySelector('.test-name').textContent.toLowerCase();
            const resultCell = row.querySelector('.result-text').textContent.toLowerCase();
            const patientCell = row.querySelector('.patient-name').textContent.toLowerCase();

            const show = testCell.includes(testQuery) && resultCell.includes(resultQuery) && patientCell.includes(patientQuery);
            row.style.display = show ? '' : 'none';
        });
    }

    if (searchTest) searchTest.addEventListener('input', filterRows);
    if (searchResult) searchResult.addEventListener('input', filterRows);
    if (searchPatient) searchPatient.addEventListener('input', filterRows);
});
</script>

</body>


</html>