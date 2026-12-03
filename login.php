<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: view_data.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servername = getenv('DB_HOST') ?: '127.0.0.1';
    $dbUser = getenv('DB_USER') ?: 'root';
    $dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
    $dbname = getenv('DB_NAME') ?: 'sensor_data';

    $conn = new mysqli($servername, $dbUser, $dbPass, $dbname);
    if ($conn->connect_error) {
        die("Database connection failed.");
    }

    $usernameInput = trim((string)($_POST['username'] ?? ''));
    $passwordHash = hash('sha256', (string)($_POST['password'] ?? ''));

    $stmt = $conn->prepare("SELECT username FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $usernameInput, $passwordHash);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        session_regenerate_id(true);
        $_SESSION['username'] = $usernameInput;
        $stmt->close();
        $conn->close();
        header("Location: view_data.php");
        exit();
    }

    $error = "Invalid username or password.";
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hydroponic Telemetry Portal Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #FAF8F5; color: #18181B; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .login-container { background-color: #FFFFFF; padding: 24px; border: 1px solid #D4D4D8; border-radius: 6px; width: 320px; }
        .login-container h1 { font-size: 20px; margin: 0 0 16px; }
        .login-container input[type="text"], .login-container input[type="password"] { width: 100%; box-sizing: border-box; padding: 10px; margin: 8px 0; border: 1px solid #D4D4D8; border-radius: 4px; }
        .login-container input[type="submit"] { background-color: #9A3412; color: #FFFFFF; border: none; padding: 11px; cursor: pointer; border-radius: 4px; width: 100%; font-weight: 700; }
        .error { color: #9A3412; margin-bottom: 12px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Telemetry Login</h1>
        <?php if ($error !== ''): ?>
            <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <form method="post" action="login.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Sign In">
        </form>
    </div>
</body>
</html>
