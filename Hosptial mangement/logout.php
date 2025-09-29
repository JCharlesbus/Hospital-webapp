<?php
session_start();
session_unset(); // Remove all session variables

header("Location: http://localhost/Hosptial%20mangement/"); // Redirect to index.php
exit;
?>