<?php
// Database credentials
$host = 'localhost';       // Database host (usually localhost)
$username = 'root';        // Your database username
$password = '';            // Your database password
$database = 'vehiclemanagement'; // The name of your database

// Establish database connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Uncomment the line below to verify the connection works (for testing only)
// echo "Database connected successfully";
?>
