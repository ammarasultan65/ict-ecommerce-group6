<?php
// XAMPP database settings
$host = "localhost";
$user = "root";
$password = "";
$database = "group6_store";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>