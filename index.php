<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

require 'db_connect.php'; // Make sure this connects to your database
?>

<!DOCTYPE html>
<html>
<head>
    <title>Network Monitor Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding: 0;
        }
        header {
            background: #2d89ef;
            color: white;
            padding: 15px 20px;
            text-align: center;
        }
        h1 {
            margin: 0;
            font-size: 28px;
        }
        .container {
            width: 90%;
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }
        h2 {
            margin-top: 0;
            color: #333;
        }
        a {
            color: #2d89ef;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #2d89ef;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .actions a {
            margin: 0 5px;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 14px;
        }
        .ping {
            background: #28a745;
            color: white;
        }
        .telnet {
            background: #ff9800;
            color: white;
        }
        .delete {
            background: #dc3545;
            color: white;
        }
        .logout {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 14px;
            background: #2d89ef;
            color: white;
            border-radius: 5px;
        }
        .logout:hover {
            background: #1e5fab;
        }
    </style>
</head>
<body>
    <header>
        <h1> Network Monitor Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    </header>

    <div class="container">
        <h2>Device Management</h2>
        <p><a href="add_device.php">➕ Add a new device</a></p>

        <table>
            <tr>
                <th>ID</th>
                <th>IP Address</th>
                <th>Hostname</th>
                <th>Status</th>
                <th>Last Seen</th>
                <th>Actions</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM devices ORDER BY id ASC");
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['ip_address']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['hostname']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['last_seen'] ?? 'N/A') . "</td>";
                    echo "<td class='actions'>
                            <a href='ping_device.php?id={$row['id']}' class='ping'>Ping</a>
                            <a href='telnet://{$row['ip_address']}' class='telnet'>Telnet</a>
                            <a href='delete_device.php?id={$row['id']}' class='delete' onclick=\"return confirm('Delete this device?');\">Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No devices found.</td></tr>";
            }
            $conn->close();
            ?>
        </table>

        <a href="logout.php" class="logout">Logout</a>
    </div>
</body>
</html>




