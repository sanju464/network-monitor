<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Include the database connection file
require_once 'db_connect.php'; 

// SQL query to fetch all devices from the table
$sql = "SELECT id, ip_address, mac_address, hostname, status, last_seen FROM devices ORDER BY hostname";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Network Devices</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 900px; margin: auto; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-online { color: green; font-weight: bold; }
        .status-offline { color: red; font-weight: bold; }
        .status-unknown { color: grey; font-style: italic; }
        .btn { padding: 8px 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .action-link { text-decoration: none; color: #007bff; }
        .action-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Network Devices</h1>
        <a href="add_device.php" class="btn">Add New Device</a>
        <a href="logout.php" class="btn" style="float: right;">Logout</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>IP Address</th>
                    <th>Hostname</th>
                    <th>Status</th>
                    <th>Last Seen</th>
                    <th>Actions</th> </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["ip_address"] . "</td>";
                        echo "<td>" . $row["hostname"] . "</td>";
                        
                        // Display status with different colors
                        echo "<td>";
                        if ($row["status"] == "online") {
                            echo "<span class='status-online'>" . $row["status"] . "</span>";
                        } elseif ($row["status"] == "offline") {
                            echo "<span class='status-offline'>" . $row["status"] . "</span>";
                        } else {
                            echo "<span class='status-unknown'>" . $row["status"] . "</span>";
                        }
                        echo "</td>";
                        
                        echo "<td>" . ($row["last_seen"] ? $row["last_seen"] : "N/A") . "</td>";

                        // Action links for Ping, Telnet, and Delete
                        echo "<td>";
                        echo "<a href='ping_test.php?ip=" . urlencode($row["ip_address"]) . "'>Ping</a> | ";
                        echo "<a href='telnet_test.php?ip=" . urlencode($row["ip_address"]) . "'>Telnet</a> | ";
                        echo "<a href='delete_device.php?id=" . urlencode($row["id"]) . "' onclick=\"return confirm('Are you sure you want to delete this device?');\">Delete</a>";
                        echo "</td>";
                        
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No devices found. Add one to get started!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>