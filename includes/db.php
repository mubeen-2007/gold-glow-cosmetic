<?php
// Database connection variables
$host = "localhost";
$user = "your_username";
$password = "your_password";
$database = "your_database_name";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection using if-else
if ($conn->connect_error) {
    echo "Database connection failed: " . $conn->connect_error;
} else {
    // Connected successfully
    // echo "Database connected successfully!";
}
?>


