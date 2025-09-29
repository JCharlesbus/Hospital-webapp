<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Log-in.css">
    <title>Log in</title>
</head>
<body>
<?php
        include("Arrow-log.php");
    ?>
    <center><h1>Log in to gain access</h1></center>
 

    <form action="" method="post">

    <div class="container">
        <label for="uname"><b>Username</b></label>
        <input type="text"  id="username" placeholder="Enter Username" name="uname" required>

        <label for="psw"><b>Password</b></label>
        <input type="password" id="password" placeholder="Enter Password" name="psw" required>

        <button type="submit" value="Log In" class="Loginbutton">Login</button>
    </div>

    </form>


<?php
session_start(); // Start session

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputUsername = $_POST['uname'];
    $inputPassword = $_POST['psw'];

    $db = new SQLite3('Hospital.db');

    if (!$db) {
        die("Database connection failed");
    }

    // Fetch user details based on the provided username
    $query = "SELECT * FROM Account_info WHERE Username = :UserName";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':UserName', $inputUsername, SQLITE3_TEXT);
    $result = $stmt->execute();

    if ($result && $row = $result->fetchArray(SQLITE3_ASSOC)) {
        // Directly compare plain text password
        if ($inputPassword === $row['Password']) {
            // Store User ID in session for authentication
            $_SESSION['Accountid'] = $row['AccountID'];
            $_SESSION['username'] = $row['UserName'];
            $_SESSION['clearance'] = $row['ClearanceLevel'];
            

            // Redirect user based on clearance level
            switch ($row['ClearanceLevel']) {
                case 'Doctor':
                    header("Location: DocHomepage.php");
                    exit;
                case 'Recepionist':
                    header("Location: ReceptHomepage.php");
                    exit;
                case 'Patient':
                    header("Location: PatHomepage.php");
                    exit;
                case 'Admin':
                    header("Location: AdminHomepage.php");
                    exit;
                default:
                    echo "<p style='color:red; text-align:center;'>Access Denied: Invalid Clearance.</p>";
            }
        } else {
            echo "<p style='color:red; text-align:center;'>Invalid username or password. Please try again.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Invalid username or password. Please try again.</p>";
    }
    $db->close();
}
?>

</body>
</html>
