<?php
$serverName = "localhost";
$dbUsername = "project01";
$dbPassword = "rDfF71yTE.6HZrfn";
$dbName = "project01";

$conn = mysqli_connect($serverName, $dbUsername, $dbPassword, $dbName);

// Check connection with better error reporting
if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to prevent issues
mysqli_set_charset($conn, "utf8mb4");
?>