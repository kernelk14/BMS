<?php
// Enable MySQLi exception reporting for better error handling
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "BMS";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    
    // Set charset to utf8mb4 for full unicode support
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    // Log the actual error internally in a real production app, 
    // and show a user-friendly message
    error_log("Database Connection Error: " . $e->getMessage());
    die("A database connection error occurred. Please try again later.");
}
?>