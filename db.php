<?php
$servername = "localhost";
$username = "root";
$password = ""; // or your root password if set
$dbname = "college_db";
$port = 3307; // <-- your MySQL port

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Uncomment to test
// echo "Connected successfully to MySQL on port $port";
?>
