<?php
// Database Credentials
$servername = "localhost";
$username   = "root";     // Default XAMPP user
$password   = "";         // Default XAMPP password is empty
$dbname     = "blog_db";  // Make sure this matches your database name in phpMyAdmin

// Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    // If connection fails, stop the script and show the error
    die("Database Connection Failed: " . $conn->connect_error);
}

// Optional: Set charset to utf8mb4 for better support of special characters
$conn->set_charset("utf8mb4");
?>