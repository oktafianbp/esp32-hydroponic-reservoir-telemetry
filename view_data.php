<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$servername = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbname = getenv('DB_NAME') ?: 'sensor_data';

$conn = new mysqli($servername, $dbUser, $dbPass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed.");
}

$limit = 100;
$stmt = $conn->prepare(
    "SELECT id, temperature, humidity, distance, led1_status, led2_status, status_air, timestamp FROM data ORDER BY timestamp DESC LIMIT ?"
);
$stmt->bind_param("i", $limit);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hydroponic Telemetry Dashboard</title>
    <meta http-equiv="refresh" content="2">
    <style>
        body { font-family: Arial, sans-serif; margin: 36px; background-color: #FAF8F5; color: #18181B; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 15px; text-align: left; background: #FFFFFF; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #D4D4D8; }
        th { background-color: #18181B; color: #FFFFFF; }
        tr:nth-of-type(even) { background-color: #F3EFE6; }
        .container { max-width: 960px; margin: 0 auto; }
        .logout { text-align: right; margin-bottom: 16px; }
        .logout a { text-decoration: none; color: #9A3412; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
        <h1>Hydroponic Reservoir &amp; Microclimate Log</h1>
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr><th>ID</th><th>Temperature (C)</th><th>Humidity (%)</th><th>Distance (cm)</th><th>Safe LED</th><th>Alert LED</th><th>Water Status</th><th>Timestamp</th></tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string)$row["id"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)$row["temperature"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)$row["humidity"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)$row["distance"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo $row["led1_status"] ? "ON" : "OFF"; ?></td>
                        <td><?php echo $row["led2_status"] ? "ON" : "OFF"; ?></td>
                        <td><?php echo htmlspecialchars((string)$row["status_air"], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)$row["timestamp"], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No telemetry rows recorded yet.</p>
        <?php endif; ?>
        <?php
        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
