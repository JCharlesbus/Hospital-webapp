<?php
$role = $_POST['role'] ?? '';
$selectedDoctorID = $_POST['Doctor'] ?? '';
$today = date('Y-m-d');
$newUserName = "";
function generateRandomPassword($length = 8) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}
$newPassword = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Log-in.css">
    <title>Create an account</title>
</head>

<body>
<?php
    include("Arrow.php");
?>

<a href="AdminHomepage.php"><button> Return to homepage</button></a>

<?php
$role = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role'])) {
    $role = $_POST['role'];
    // Just for testing: echo the selected role
    echo "<p>Selected role: <strong>$role</strong></p>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Doctor'])) {
    $selectedDoctorID = $_POST['Doctor'];
    // You can now use $selectedDoctorID however you need
    echo "Selected Doctor ID: " . htmlspecialchars($selectedDoctorID);
}


?>

<form action="" method="post">
  <label for="role">Select Role:</label>
  <select name="role" id="role" onchange="this.form.submit()">
    <option value="">-- Select a Role --</option>
    <option value="Patient" <?php if ($role === "Patient") echo 'selected'; ?>>Patient</option>
    <option value="Doctor" <?php if ($role === "Doctor") echo 'selected'; ?>>Doctor</option>
    <option value="Receptionist" <?php if ($role === "Receptionist") echo 'selected'; ?>>Receptionist</option>
    <option value="Admin" <?php if ($role === "Admin") echo 'selected'; ?>>Admin</option>
  </select>
  <noscript><button type="submit">Submit</button></noscript>
</form>

<?php
$db = new SQLite3('Hospital.db');

// Only show this form if the selected role is Patient
if ($role === "Patient") {
    $doctorResults = $db->query("SELECT DoctorID, FirstName, LastName FROM Doctor");

    echo '
    <h2>Fill in patient details</h2>
    <div class="main">
        <form action="" method="post">
            <input type="hidden" name="role" value="' . htmlspecialchars($role) . '">

            <label for="Doctor">Select Doctor:</label>
            <select name="Doctor" id="Doctor" required>
                <option value="">-- Select a Doctor --</option>';

    while ($row = $doctorResults->fetchArray(SQLITE3_ASSOC)) {
        $doctorID = $row['DoctorID'];
        $firstName = htmlspecialchars($row['FirstName']);
        $lastName = htmlspecialchars($row['LastName']);
        echo "<option value=\"$doctorID\">$doctorID - $firstName $lastName</option>";
    }

    echo '
            </select><br><br>

            <input type="text" id="PatientFName" name="PatientFName" placeholder="Enter First Name" required>
            <input type="text" id="PatientLName" name="PatientLName" placeholder="Enter Last Name" required>
            <input type="text" id="PhoneNumber" name="PhoneNumber" placeholder="Enter Patient Phone Number" required>
            <input type="text" id="Address" name="Address" placeholder="Enter Patient Address" required>
            <input type="text" id="PostCode" name="PostCode" placeholder="Enter Post Code" required>
            <input type="date" id="Dateofbirth" name="Dateofbirth" max="' . $today . '" required> Input date of birth
            <br><br>
            <button type="submit">Add Patient Details</button>
        </form>
    </div>';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['PatientFName'])) {
    // Sanitize form inputs
    $fname = htmlspecialchars($_POST['PatientFName']);
    $lname = htmlspecialchars($_POST['PatientLName']);
    $phone = htmlspecialchars($_POST['PhoneNumber']);
    $address = htmlspecialchars($_POST['Address']);
    $postcode = htmlspecialchars($_POST['PostCode']);
    $dob = htmlspecialchars($_POST['Dateofbirth']);

    // Insert into Patient table
    $stmt = $db->prepare("INSERT INTO Patient (FirstName, LastName, PhoneNumber, Address, PostCode, DateOfBirth, DoctorID) 
                          VALUES (:fname, :lname, :phone, :address, :postcode, :dob, :doctorID)");
    $stmt->bindValue(':fname', $fname);
    $stmt->bindValue(':lname', $lname);
    $stmt->bindValue(':phone', $phone);
    $stmt->bindValue(':address', $address);
    $stmt->bindValue(':postcode', $postcode);
    $stmt->bindValue(':dob', $dob);
    $stmt->bindValue(':doctorID', $selectedDoctorID);
    $stmt->execute();

    // Get new PatientID
    $newPatientID = $db->lastInsertRowID();

    // Generate credentials
    $newUserName = strtolower($fname . $lname . $newPatientID);
    $newPassword = generateRandomPassword();

    // Insert into Account_info
    $accStmt = $db->prepare("INSERT INTO Account_info (UserName, Password, ClearanceLevel, PatientID) 
                             VALUES (:username, :password, :clearance, :patientID)");
    $accStmt->bindValue(':username', $newUserName);
    $accStmt->bindValue(':password', $newPassword);
    $accStmt->bindValue(':clearance', 'Patient');
    $accStmt->bindValue(':patientID', $newPatientID);
    $accStmt->execute();

    // Display plaintext credentials
    echo "<div class='credentials'>";
    echo "<p><strong>New Patient Added!</strong></p>";
    echo "<p>Username: <strong>$newUserName</strong></p>";
    echo "<p>Password: <strong>$newPassword</strong></p>";
    echo "</div>";
}

/* --------------  below is the code for creatng a doctor account and entry--------------------*/

if ($role === "Doctor") {
    echo '
    <h2> Fill in doctor details</h2>
    <div class="main">
        <form action="" method="post">
            <input type="text" id="DoctorFName" name="DoctorFName" placeholder="Enter First Name" required>
            <input type="text" id="DoctorLName" name="DoctorLName" placeholder="Enter Last Name" required>
            <input type="text" id="PhoneNumber" name="PhoneNumber" placeholder="Enter Doctor Phone number" required>
            <input type="text" id="Address" name="Address" placeholder="Enter Doctor Address" required>
            <input type="text" id="PostCode" name="PostCode" placeholder="Enter Post code" required>
            <input type="date" id="Dateofbirth" name="Dateofbirth" max="' . $today . '" required> Input date of birth
            <button type="submit">Add Doctor details</button>
        </form>
    </div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['DoctorFName'])) {
    $doctorFname = htmlspecialchars($_POST['DoctorFName']);
    $doctorLname = htmlspecialchars($_POST['DoctorLName']);
    $phone = htmlspecialchars($_POST['PhoneNumber']);
    $address = htmlspecialchars($_POST['Address']);
    $postcode = htmlspecialchars($_POST['PostCode']);
    $dob = htmlspecialchars($_POST['Dateofbirth']);

    // Insert doctor details into the database
    $stmt = $db->prepare("INSERT INTO Doctor (FirstName, LastName, PhoneNumber, Address, PostCode, DateOfBirth) 
                          VALUES (:fname, :lname, :phone, :address, :postcode, :dob)");
    $stmt->bindValue(':fname', $doctorFname);
    $stmt->bindValue(':lname', $doctorLname);
    $stmt->bindValue(':phone', $phone);
    $stmt->bindValue(':address', $address);
    $stmt->bindValue(':postcode', $postcode);
    $stmt->bindValue(':dob', $dob);
    $stmt->execute();

    // Get new DoctorID
    $newDoctorID = $db->lastInsertRowID();

    // Generate credentials
    $newUserName = strtolower($doctorFname . $doctorLname . $newDoctorID);
    $newPassword = generateRandomPassword();

    // Insert into Account_info
    $accStmt = $db->prepare("INSERT INTO Account_info (UserName, Password, ClearanceLevel, DoctorID) 
                             VALUES (:username, :password, :clearance, :doctorID)");
    $accStmt->bindValue(':username', $newUserName);
    $accStmt->bindValue(':password', $newPassword);
    $accStmt->bindValue(':clearance', 'Doctor');
    $accStmt->bindValue(':doctorID', $newDoctorID); // Corrected from patientID to doctorID
    $accStmt->execute();

    // Display plaintext credentials
    echo "<div class='credentials'>";
    echo "<p><strong>New Doctor Added!</strong></p>";
    echo "<p>Username: <strong>$newUserName</strong></p>";
    echo "<p>Password: <strong>$newPassword</strong></p>";
    echo "</div>";
}

/* --------------  below is the code for creatng a receptionist entry--------------------*/

if ($role === "Receptionist") {
    echo '
    <h2> Fill in receptionist details</h2>
    <div class="main">
        <form action="" method="post">
            <input type="text" id="ReceptionistFName" name="ReceptionistFName" placeholder="Enter First Name" required>
            <input type="text" id="ReceptionistLName" name="ReceptionistLName" placeholder="Enter Last Name" required>
            <button type="submit">Add Receptionist</button>
        </form>
    </div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ReceptionistFName'])) {
    $receptionistFname = htmlspecialchars($_POST['ReceptionistFName']);
    $receptionistLname = htmlspecialchars($_POST['ReceptionistLName']);
    
    // Generate credentials
    $newUserName = strtolower($receptionistFname . $receptionistLname . rand(1000, 9999)); // Generate a basic username
    $newPassword = generateRandomPassword();

    // Insert into Account_info table
    $accStmt = $db->prepare("INSERT INTO Account_info (UserName, Password, ClearanceLevel) 
                             VALUES (:username, :password, :clearance)");
    $accStmt->bindValue(':username', $newUserName);
    $accStmt->bindValue(':password', $newPassword);
    $accStmt->bindValue(':clearance', 'Receptionist'); // Now the role is Receptionist
    $accStmt->execute();

    // Display plaintext credentials
    echo "<div class='credentials'>";
    echo "<p><strong>New Receptionist Account Added!</strong></p>";
    echo "<p>Username: <strong>$newUserName</strong></p>";
    echo "<p>Password: <strong>$newPassword</strong></p>";
    echo "</div>";
}

/* --------------  below is the code for creatng a admin entry--------------------*/

if ($role === "Admin") {
    echo '
    <h2> Fill in admin details</h2>
    <div class="main">
        <form action="" method="post">
            <input type="text" id="AdminFName" name="AdminFName" placeholder="Enter First Name" required>
            <input type="text" id="AdminLName" name="AdminLName" placeholder="Enter Last Name" required>
            <button type="submit">Add Admin</button>
        </form>
    </div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['AdminFName'])) {
    $adminFname = htmlspecialchars($_POST['AdminFName']);
    $adminLname = htmlspecialchars($_POST['AdminLName']);
    
    // Generate credentials
    $newUserName = strtolower($adminFname . $adminLname . rand(1000, 9999)); // Generate a basic username
    $newPassword = generateRandomPassword();

    // Insert into Account_info table
    $accStmt = $db->prepare("INSERT INTO Account_info (UserName, Password, ClearanceLevel) 
                             VALUES (:username, :password, :clearance)");
    $accStmt->bindValue(':username', $newUserName);
    $accStmt->bindValue(':password', $newPassword);
    $accStmt->bindValue(':clearance', 'Admin'); // Now the role is Admin
    $accStmt->execute();

    // Display plaintext credentials
    echo "<div class='credentials'>";
    echo "<p><strong>New Admin Account Added!</strong></p>";
    echo "<p>Username: <strong>$newUserName</strong></p>";
    echo "<p>Password: <strong>$newPassword  (only present in test version for marker testing ease.</strong></p>";
    echo "</div>";
}


?>



</body>

</html>