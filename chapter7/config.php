
<?php

// Database connection settings
$host = "localhost";
$username = "root";
$password = "";
$database = "schoolapi";

// Create database connection
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

// Set character encoding
$conn->set_charset("utf8mb4");

?>