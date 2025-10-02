<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'db_connect.php'; // your connection file that creates $conn

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1) Read + sanitize inputs
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Remove non-printable control chars (helps with hidden characters)
    $password = preg_replace('/[\x00-\x1F\x7F]/u', '', $password);

    // 2) Prepare and execute statement (prevents SQL injection)
    $stmt = $conn->prepare("SELECT username, password FROM users WHERE username = ?");
    if ($stmt === false) {
        // prepare failed (very unlikely). You can log or show a friendly message.
        $error = "An internal error occurred. Try again later.";
    } else {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // 3) Verify result
        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // 4) Verify password (hashed in DB)
            if (password_verify($password, $user['password'])) {
                // 5) Successful login: regenerate session id, set session vars
                session_regenerate_id(true);
                $_SESSION['logged_in'] = true;
                $_SESSION['username'] = $user['username'];

                // 6) Clean up and redirect
                $stmt->close();
                $conn->close();
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid credentials. Try again.";
            }
        } else {
            $error = "Invalid credentials. Try again.";
        }

        // close statement
        $stmt->close();
    }

    // close connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Network Monitor</title>
    <style>
        /* Reset some defaults */
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }

        body {
            background: #f4f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2d89ef;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #2d89ef;
            outline: none;
            box-shadow: 0 0 5px rgba(45, 137, 239, 0.5);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2d89ef;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #1e5fab;
        }

        .error-message {
            color: #dc3545;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Network Monitor Login</h2>

        <?php if (!empty($error)) echo "<div class='error-message'>{$error}</div>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <!-- <div class="footer">
    &copy; <?php echo date("Y"); ?> Network Monitor
</div> -->
    </div>
</body>
</html>