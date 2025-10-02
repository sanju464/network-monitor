<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}
require 'db_connect.php'; // or db.php

$message = "";

if (isset($_POST['submit'])) {
    $ip_address = $_POST['ip_address'];
    $mac_address = $_POST['mac_address'];
    $hostname = $_POST['hostname'];

    // Use a prepared statement to prevent SQL injection
    $sql = "INSERT INTO devices (ip_address, mac_address, hostname, status, last_seen) VALUES (?, ?, ?, 'unknown', NULL)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $ip_address, $mac_address, $hostname);

    if ($stmt->execute()) {
        $message = "<div style='color:green;'>✅ New device added successfully!</div>";
    } else {
        $message = "<div style='color:red;'>❌ Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Device</title>
</head>
<body>
    <h2>Add New Device</h2>
    <form action="" method="POST">
        <input type="text" name="ip_address" placeholder="IP Address" required><br><br>
        <input type="text" name="mac_address" placeholder="MAC Address" required><br><br>
        <input type="text" name="hostname" placeholder="Hostname" required><br><br>
        <button type="submit" name="submit">Add Device</button>
    </form>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>
</body>
</html>