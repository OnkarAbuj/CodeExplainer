<?php
// Database Configuration
$host = "localhost";   // Server name (XAMPP runs locally)
$user = "root";        // Default username in XAMPP
$pass = "";            // Default password is empty in XAMPP
$dbname = "codeexplainer_db"; // Database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
