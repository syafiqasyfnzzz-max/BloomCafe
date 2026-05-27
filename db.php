<?php
// Improved DB connection: set database name to the schema in your SQL dump
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dessertbloom_db"; // ensure this DB exists (see instructions below)

try {
  $conn = new mysqli($servername, $username, $password, $dbname);
  $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
  error_log("DB connection error: " . $e->getMessage());
  http_response_code(500);
  die("Database connection failed. Please import the database `dessertbloom_db` and verify credentials.");
}
?>