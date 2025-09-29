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
</head>

<body>
<?php include("Arrow.php"); ?>
<?php
if ($clearance =="Admin") {
echo "<a href=http://localhost/Hosptial%20mangement/CreateAccount.php><button>Add Account</button></a>"; 
}
?>
<center><h1 class="center-n-large-h">Account Info</h1></center>
<a href="AdminHomepage.php"><button> Return to homepage</button></a>

<input type="text" id="searchBox" placeholder="Search by Account ID...">
<input type="text" id="searchBox1" placeholder="Search by UserName...">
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


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deleteAccountID'])) {
    $deleteAccountID = $_POST['deleteAccountID'];

    try {
        $deleteStmt = $pdo->prepare("DELETE FROM Account_info WHERE AccountID = :AccountID");
        $deleteStmt->bindValue(':AccountID', $deleteAccountID, PDO::PARAM_INT);
        if ($deleteStmt->execute()) {
            echo "<p class='success-message'>Account  deleted successfully!</p>";
        } else {
            echo "<p class='error-message'>Error deleting Account .</p>";
        }
    } catch (PDOException $e) {
        echo "<p class='error-message'>Database error: " . $e->getMessage() . "</p>";
    }
}


$selectQuery = "SELECT * FROM Account_info";
$result = $db->query($selectQuery);
$hasAccounts = false;
$tableRows = "";

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $hasAccounts = true;

    $rowAccountID = $row['AccountID'];
    $username = $row['UserName'];
    $clearance = $row['ClearanceLevel'];
    $doctorID = $row['DoctorID'];
    $patientID = $row['PatientID'];

    $tableRows .= "<tr>
        <td class='account-id'>$rowAccountID</td>
        <td class='username'>$username</td>
        <td>$clearance</td>
        <td>" . ($doctorID ? $doctorID : '-') . "</td>
        <td>" . ($patientID ? $patientID : '-') . "</td>
        <td>
            <button onclick=\"handleUpdate('$rowAccountID', '$username', '$clearance', '$doctorID', '$patientID')\">Update</button>
            <form action='' method='post' style='display:inline;'>
                <input type='hidden' name='deleteAccountID' value='$rowAccountID'>
                <button type='submit'>Delete</button>
            </form>
        </td>
    </tr>";
}

if ($hasAccounts) {
    echo "<table border='1' id='accountTable'>
        <thead>
        <tr>
            <th>Account ID</th>
            <th>Username</th>
            <th>Clearance Level</th>
            <th>Doctor ID</th>
            <th>Patient ID</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>";
    echo $tableRows;
    echo "</tbody></table>";
} else {
    echo "<p style='text-align:center;'>No account records found.</p>";
}
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchID = document.getElementById('searchBox');
    const searchUser = document.getElementById('searchBox1');
    const table = document.getElementById('accountTable');
    const rows = table.querySelectorAll('tbody tr');

    function filterTable() {
        const idQuery = searchID.value.toLowerCase();
        const userQuery = searchUser.value.toLowerCase();

        rows.forEach(row => {
            const idCell = row.querySelector('.account-id').textContent.toLowerCase();
            const userCell = row.querySelector('.username').textContent.toLowerCase();

            const matchID = idCell.includes(idQuery);
            const matchUser = userCell.includes(userQuery);

            row.style.display = (matchID && matchUser) ? '' : 'none';
        });
    }

    searchID.addEventListener('input', filterTable);
    searchUser.addEventListener('input', filterTable);
});
</script>

</body>

</html>