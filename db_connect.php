<?php
// Database configuration
// TODO: STUDENTS SHOULD UPDATE THESE WITH THEIR DATABASE CREDENTIALS

$servername = "localhost";  // Usually "localhost"
$username = "root";         // Your MySQL username
$password = "";             // Your MySQL password
$database = "projects_db"; // Database name

// Create connection
// TODO: STUDENTS SHOULD COMPLETE THIS SECTION
// HINT: Use mysqli_connect() function


$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Uncomment the line below to see success message (useful for debugging)
echo "Connected successfully to database!";


?>
