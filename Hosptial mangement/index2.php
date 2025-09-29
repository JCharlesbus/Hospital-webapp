<?php
// Create or open an SQLite3 database
$db = new SQLite3('C:\xampp\htdocs\Hosptial mangement\Hospital.db');
// Check if the database was created or opened successfully
if ($db) {
echo "Database created/opened successfully!";
} else {
echo "Failed to open/create the database.";
}
// Close the database connection when done

echo "Session Save Path: ".session_save_path();
$db->close();
?>
