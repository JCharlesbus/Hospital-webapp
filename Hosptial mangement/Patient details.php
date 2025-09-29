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

// Fetch doctor list
$doctorList = [];
$doctorQuery = $pdo->query("SELECT DoctorID, FirstName, LastName FROM Doctor");
while ($doc = $doctorQuery->fetch(PDO::FETCH_ASSOC)) {
    $doctorList[] = $doc;
}

// Fetch emergency contact list
$emergencyList = [];
$emergencyQuery = $pdo->query("SELECT EmergencyiD, FirstName, LastName FROM EmergencyContact");
while ($em = $emergencyQuery->fetch(PDO::FETCH_ASSOC)) {
    $emergencyList[] = $em;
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
    <script>
const doctorOptions = <?= json_encode($doctorList) ?>;
const emergencyOptions = <?= json_encode($emergencyList) ?>;

function handleUpdate(patientID, firstName, lastName, dob, phone, address, postcode, doctorID, emergencyID, relation) {
    const existing = document.getElementById("updatePopup");
    if (existing) existing.remove();

    const wrapper = document.createElement("div");
    wrapper.id = "updatePopup";
    wrapper.style.position = "fixed";
    wrapper.style.top = "50%";
    wrapper.style.left = "50%";
    wrapper.style.transform = "translate(-50%, -50%)";
    wrapper.style.background = "#fff";
    wrapper.style.padding = "20px";
    wrapper.style.border = "1px solid #ccc";
    wrapper.style.zIndex = "1000";
    wrapper.style.boxShadow = "0 0 15px rgba(0,0,0,0.3)";
    wrapper.style.maxWidth = "400px";
    wrapper.style.fontFamily = "Arial, sans-serif";

    wrapper.innerHTML = `
        <form method="POST" id="updateForm">
            <h3 style="text-align:center;">Update Patient Info</h3>
            <label>First Name:<br><input name="firstName" value="${firstName}" required></label><br><br>
            <label>Last Name:<br><input name="lastName" value="${lastName}" required></label><br><br>
            <label>Date of Birth:<br><input name="dob" type="date" value="${dob}" required></label><br><br>
            <label>Phone:<br><input name="phone" value="${phone}" required></label><br><br>
            <label>Address:<br><input name="address" value="${address}" required></label><br><br>
            <label>Postcode:<br><input name="postcode" value="${postcode}" required></label><br><br>

            <label>Doctor:<br>
                <select name="doctorID" id="doctorDropdown" required></select>
            </label><br><br>

            <label>Emergency Contact:<br>
                <select name="emergencyID" id="emergencyDropdown" required></select>
            </label><br><br>

            <label>Relation:<br><input name="relation" value="${relation}" required></label><br><br>

            <input type="hidden" name="updatePatientID" value="${patientID}">
            <div style="text-align:right;">
                <button type="submit">Submit</button>
                <button type="button" onclick="document.getElementById('updatePopup').remove()">Cancel</button>
            </div>
        </form>
    `;

    document.body.appendChild(wrapper);

    // Populate dropdowns
    const docSelect = document.getElementById('doctorDropdown');
    doctorOptions.forEach(doc => {
        const option = document.createElement('option');
        option.value = doc.DoctorID;
        option.text = `Dr. ${doc.FirstName} ${doc.LastName}`;
        if (doc.DoctorID == doctorID) option.selected = true;
        docSelect.appendChild(option);
    });

    const emSelect = document.getElementById('emergencyDropdown');
    emergencyOptions.forEach(em => {
    const option = document.createElement('option');
    option.value = em.EmergencyiD;
    option.text = `${em.FirstName} ${em.LastName}`;
    if (em.EmergencyiD == emergencyID) option.selected = true;
    emSelect.appendChild(option);});
}
</script>

</head>

<body>
<?php
    include("Arrow.php");
?>
<?php

if ($clearance =="Admin") {
echo "<a href=http://localhost/Hosptial%20mangement/CreateAccount.php><button>Add a new patient</button></a>"; 
}
?>
<center><h1 class="center-n-large-h">Patient Details</h1></center>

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
if ($clearance != "Patient") {
    echo "<input type='text' id='searchByPatient' placeholder='Search by Patient Name...'>
          <input type='text' id='searchByDoctor' placeholder='Search by Doctor Name...'>
          <br><br>";
}
?>



<?php
$db = new SQLite3('Hospital.db');

if ($clearance === "Doctor" || $clearance === "Admin") {
    $selectQuery = "SELECT * FROM Patient WHERE Archived IS NULL";
} elseif ($clearance === "Patient") {
    $selectQuery = "SELECT * FROM Patient WHERE PatientID = '$userID'";
} else {
    die("Leave. Now.");
}

// Handle patient deletion request
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deletePatientID'])) {
        $deletePatientID = $_POST['deletePatientID'];
    
        if ($clearance !== "Admin") {
            echo "<p class='error-message'>You do not have permission to delete patient records.</p>";
        } else {
            try {
                // Delete from Account_info
                $deleteAccount = $pdo->prepare("DELETE FROM Account_info WHERE PatientID = :PatientID");
                $deleteAccount->bindValue(':PatientID', $deletePatientID, PDO::PARAM_INT);
    
                if ($deleteAccount->execute()) {
                    // Archive Medical_history
                    $deleteHistory = $pdo->prepare("UPDATE Medical_history SET Archived = 'True' WHERE PatientID = :PatientID");
                    $deleteHistory->bindValue(':PatientID', $deletePatientID, PDO::PARAM_INT);
                    $deleteHistory->execute();

                    // Archive patient details
                    $archivePatient = $pdo->prepare("UPDATE Patient SET Archived = 'True' WHERE PatientID = :PatientID");
                    $archivePatient->bindValue(':PatientID', $deletePatientID, PDO::PARAM_INT);
                    $archivePatient->execute();
                    echo "<p class='success-message'>Patient record deleted successfully.</p>";
                } else {
                    echo "<p class='error-message'>Failed to delete patient record.</p>";
                }
            } catch (PDOException $e) {
                echo "<p class='error-message'>Database error: " . $e->getMessage() . "</p>";
            }
        }
    }
    


$result = $db->query($selectQuery);
$hasPatients = false;
$tableRows = "";

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $hasPatients = true;

    $patientID = $row['PatientID'];
    $firstName = $row['FirstName'];
    $lastName = $row['LastName'];
    $phone = $row['PhoneNumber'];
    $address = $row['Address'];
    $postcode = $row['PostCode'];
    $dob = $row['DateOfBirth'];
    $doctorID = $row['DoctorID'];
    $emergencyID = $row['EmergencyID'];
    $relation = $row['RelationToEmergencyCon'];

    $patientName = "$firstName $lastName";

    $doctorResult = $db->query("SELECT FirstName, LastName FROM Doctor WHERE DoctorID = '$doctorID'");
    $doctorData = $doctorResult->fetchArray(SQLITE3_ASSOC);
    $doctorName = $doctorData ? "Dr. " . $doctorData['FirstName'] . " " . $doctorData['LastName'] : "Unknown Doctor";

    $tableRows .= "<tr>
        <td class='patient-name'>$patientName</td>
        <td>$dob</td>
        <td>$phone</td>
        <td>$address</td>
        <td>$postcode</td>
        <td class='doctor-name'>$doctorName</td>
        <td>$relation</td>";

    if ($clearance === "Admin") {
        $tableRows .= "<td>
            <button onclick=\"handleUpdate('$patientID', '$firstName', '$lastName', '$dob', '$phone', '$address', '$postcode', '$doctorID', '$emergencyID', '$relation')\">Update</button>
            <form action='' method='post' style='display:inline;'>
                <input type='hidden' name='deletePatientID' value='$patientID'>
                <button type='submit'>Delete</button>
            </form>
        </td>

        <td>
        <button onclick=\"handleUpdate('$patientID', '$firstName', '$lastName', '$dob', '$phone', '$address', '$postcode', '$doctorID', '$emergencyID', '$relation')\">Update</button>
             <form action='' method='post' style='display:inline;'>
                <input type='hidden' name='updatePopup' value='$patientID'>
                <button type='submit'>Edit</button>
             </form>
        </td>
        ";
    }

    $tableRows .= "</tr>";
}

if ($hasPatients) {
    echo "<table border='1' id='patientTable'>
        <thead>
        <tr>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Postcode</th>
            <th>Doctor</th>
            <th>Emergency Relation</th>";
    
    if ($clearance === "Admin") {
        echo "<th>Actions</th>";
    }

    echo "</tr></thead><tbody>";
    echo $tableRows;
    echo "</tbody></table>";
} else {
    echo "<p style='text-align:center;'>No patient records found.</p>";
}
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchByPatient = document.getElementById('searchByPatient');
    const searchByDoctor = document.getElementById('searchByDoctor');
    const rows = document.querySelectorAll('#patientTable tbody tr');

    function filterRows() {
        const patientQuery = searchByPatient.value.toLowerCase();
        const doctorQuery = searchByDoctor.value.toLowerCase();

        rows.forEach(row => {
            const patientCell = row.querySelector('.patient-name').textContent.toLowerCase();
            const doctorCell = row.querySelector('.doctor-name').textContent.toLowerCase();

            const show = patientCell.includes(patientQuery) && doctorCell.includes(doctorQuery);
            row.style.display = show ? '' : 'none';
        });
    }

    searchByPatient.addEventListener('input', filterRows);
    searchByDoctor.addEventListener('input', filterRows);
});
</script>
</body>

</body>

</html>