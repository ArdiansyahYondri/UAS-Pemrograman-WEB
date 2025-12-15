<?php
// Database connection settings for XAMPP MySQL
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$dbname = "ARDstudio";

// Create connection using mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Echo success message for testing
echo "Connected successfully to database 'ARDstudio'";
?>
