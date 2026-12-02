<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Konfigurasi koneksi database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sensor_data";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Mengambil data dari tabel
$sql = "SELECT * FROM data ORDER BY timestamp DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Sensor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #009879;
            color: white;
        }
        tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .container {
            width: 80%;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .logout {
            text-align: right;
            margin-bottom: 20px;
        }
        .logout a {
            text-decoration: none;
            color: #009879;
            font-weight: bold;
        }
        .led-status {
            font-weight: bold;
        }
    </style>
</head>
    <meta http-equiv="refresh" content="2">
<body>
    <div class="container">
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
        <h1>Data Sensor</h1>
        <?php
        if ($result->num_rows > 0) {
            echo "<table><tr><th>ID</th><th>Temperature (°C)</th><th>Humidity (%)</th><th>Distance (cm)</th><th>LED Hijau</th><th>LED Merah</th><th>Status Air</th><th>Timestamp</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["temperature"] . "</td>";
                echo "<td>" . $row["humidity"] . "</td>";
                echo "<td>" . $row["distance"] . "</td>";
                echo "<td class='" . ($row["led1_status"] ? "led-on" : "led-off") . "'>" . ($row["led1_status"] ? "ON" : "OFF") . "</td>";
                echo "<td class='" . ($row["led2_status"] ? "led-on" : "led-off") . "'>" . ($row["led2_status"] ? "ON" : "OFF") . "</td>";
                echo "<td>" . $row["status_air"] . "</td>";
                echo "<td>" . $row["timestamp"] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No data found</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
