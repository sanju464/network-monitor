<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "test123";
$db   = "network_monitor"; // <-- Change this from 'temp'
$port = 3306; // If you are not using port 3307, remove it from the next line.

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}
?>