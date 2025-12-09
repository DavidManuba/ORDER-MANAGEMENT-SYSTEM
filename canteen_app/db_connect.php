<?php
// Configuration for the database connection
$host = "localhost"; // Usually localhost for XAMPP
$user = "root";      // Default XAMPP username
$pass = "";          // Default XAMPP password (often blank)
$db = "ordercanteen"; // The database you created

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set
$conn->set_charset("utf8mb4");
?>