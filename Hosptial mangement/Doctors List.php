<?php
session_start();
if (!isset($_SESSION['Accountid'])  ||$_SESSION['clearance'] !== "Admin") {
    // Redirect back to login page if no session is found or clearance is wrong
    header("Location: http://localhost/Hosptial%20mangement/");
    exit; }

$accountID = $_SESSION['Accountid'];
$clearance = $_SESSION['clearance'];
$userID = null; // Variable to store DoctorID or PatientID

// Database connection (SQLite)
$databasePath = "C:/xampp/htdocs/Hosptial mangement/Hospital.db";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Log-in.css">
    <title>Schedule</title>
    <script>
function handleUpdate(doctorID, firstName, lastName, dob, phone, address, postcode) {
    const newFirstName = prompt("Enter new First Name:", firstName);
    const newLastName = prompt("Enter new Last Name:", lastName);
    const newDOB = prompt("Enter Date of Birth (YYYY-MM-DD):", dob);
    const newPhone = prompt("Enter Phone Number:", phone);
    const newAddress = prompt("Enter Address:", address);
    const newPostcode = prompt("Enter Postcode:", postcode);

    if (
        newFirstName === null || newLastName === null || newDOB === null ||
        newPhone === null || newAddress === null || newPostcode === null
    ) {
        alert("Update cancelled.");
        return;
    }

    const form = document.createElement("form");
    form.method = "POST";

    form.innerHTML = `
        <input type="hidden" name="updateDoctorID" value="${doctorID}">
        <input type="hidden" name="firstName" value="${newFirstName}">
        <input type="hidden" name="lastName" value="${newLastName}">
        <input type="hidden" name="dob" value="${newDOB}">
        <input type="hidden" name="phone" value="${newPhone}">
        <input type="hidden" name="address" value="${newAddress}">
        <input type="hidden" name="postcode" value="${newPostcode}">
    `;

    document.body.appendChild(form);
    form.submit();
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

<center><h1 class="center-n-large-h">Doctor</h1></center>
<input type="text" id="searchByName" placeholder="Search by Doctor Name...">
<input type="text" id="searchByID" placeholder="Search by Doctor ID...">
<br><br>

<?php
$db = new SQLite3('Hospital.db');

try {
    $pdo = new PDO("sqlite:" . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deleteDoctorID'])) {
    $deleteDoctorID = $_POST['deleteDoctorID'];

    try {
        $deleteStmt = $pdo->prepare("UPDATE Doctor SET Archived = 'True' WHERE DoctorID = :DoctorID");
        $deleteStmt->bindValue(':DoctorID', $deleteDoctorID, PDO::PARAM_INT);
        if ($deleteStmt->execute()) {
            echo "<p class='success-message'>Doctor information has been archived successfully!</p>";
        } else {
            echo "<p class='error-message'>Error deleting Doctor .</p>";
        }
    } catch (PDOException $e) {
        echo "<p class='error-message'>Database error: " . $e->getMessage() . "</p>";
    }

    try {
        $deleteStmt = $pdo->prepare("DELETE FROM Account_info WHERE DoctorID = :DoctorID");
        $deleteStmt->bindValue(':DoctorID', $deleteDoctorID, PDO::PARAM_INT);
        if ($deleteStmt->execute()) {
            echo "<p class='success-message'>Doctor account deleted successfully!</p>";
        } else {
            echo "<p class='error-message'>Error deleting Doctor .</p>";
        }
    } catch (PDOException $e) {
        echo "<p class='error-message'>Database error: " . $e->getMessage() . "</p>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateDoctorID'])) {
    $updateDoctorID = $_POST['updateDoctorID'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $postcode = $_POST['postcode'];

    try {
        $updateStmt = $pdo->prepare("
            UPDATE Doctor
            SET FirstName = :firstName,
                LastName = :lastName,
                DateOfBirth = :dob,
                PhoneNumber = :phone,
                Address = :address,
                PostCode = :postcode
            WHERE DoctorID = :doctorID
        ");

        $updateStmt->bindValue(':firstName', $firstName, PDO::PARAM_STR);
        $updateStmt->bindValue(':lastName', $lastName, PDO::PARAM_STR);
        $updateStmt->bindValue(':dob', $dob, PDO::PARAM_STR);
        $updateStmt->bindValue(':phone', $phone, PDO::PARAM_STR);
        $updateStmt->bindValue(':address', $address, PDO::PARAM_STR);
        $updateStmt->bindValue(':postcode', $postcode, PDO::PARAM_STR);
        $updateStmt->bindValue(':doctorID', $updateDoctorID, PDO::PARAM_INT);

        if ($updateStmt->execute()) {
            echo "<p class='success-message'>Doctor information updated successfully!</p>";
        } else {
            echo "<p class='error-message'>Failed to update doctor information.</p>";
        }
    } catch (PDOException $e) {
        echo "<p class='error-message'>Database error: " . $e->getMessage() . "</p>";
    }
}


$selectQuery = "SELECT * FROM Doctor WHERE Archived IS NULL";
$result = $db->query($selectQuery);
$hasDoctors = false;
$tableRows = "";

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $hasDoctors = true;

    $doctorID = $row['DoctorID'];
    $firstName = $row['FirstName'];
    $lastName = $row['LastName'];
    $phone = $row['PhoneNumber'];
    $address = $row['Address'];
    $postcode = $row['PostCode'];
    $dob = $row['DateOfBirth'];

    $tableRows .= "<tr>
        <td class='doctor-id'>$doctorID</td>
        <td class='doctor-name'>$firstName $lastName</td>
        <td>$dob</td>
        <td>$phone</td>
        <td>$address</td>
        <td>$postcode</td>
        <td>
            <button onclick=\"handleUpdate('$doctorID', '$firstName', '$lastName', '$dob', '$phone', '$address', '$postcode')\">Update</button>
            <form action='' method='post' style='display:inline;'>
                <input type='hidden' name='deleteDoctorID' value='$doctorID'>
                <button type='submit'>Delete</button>
            </form>
        </td>
    </tr>";
}

if ($hasDoctors) {
    echo "<table border='1' id='doctorTable'>
        <thead>
        <tr>
            <th>Doctor ID</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Postcode</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>";
    echo $tableRows;
    echo "</tbody></table>";
} else {
    echo "<p style='text-align:center;'>No doctor records found.</p>";
}
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchByName = document.getElementById('searchByName');
    const searchByID = document.getElementById('searchByID');
    const rows = document.querySelectorAll('#doctorTable tbody tr');

    function filterRows() {
        const nameQuery = searchByName.value.toLowerCase();
        const idQuery = searchByID.value.toLowerCase();

        rows.forEach(row => {
            const nameCell = row.querySelector('.doctor-name').textContent.toLowerCase();
            const idCell = row.querySelector('.doctor-id').textContent.toLowerCase();

            const show = nameCell.includes(nameQuery) && idCell.includes(idQuery);
            row.style.display = show ? '' : 'none';
        });
    }

    searchByName.addEventListener('input', filterRows);
    searchByID.addEventListener('input', filterRows);
});
</script>




</body>

</html>