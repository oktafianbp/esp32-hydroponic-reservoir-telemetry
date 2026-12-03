<?php
$servername = getenv('DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbname = getenv('DB_NAME') ?: 'sensor_data';

$conn = new mysqli($servername, $dbUser, $dbPass, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $conn->close();
    die("POST method required.");
}

$temperature = filter_input(INPUT_POST, 'temperature', FILTER_VALIDATE_FLOAT);
$humidity = filter_input(INPUT_POST, 'humidity', FILTER_VALIDATE_FLOAT);
$distance = filter_input(INPUT_POST, 'distance', FILTER_VALIDATE_FLOAT);

if ($temperature === false || $humidity === false || $distance === false || $temperature === null || $humidity === null || $distance === null) {
    http_response_code(422);
    $conn->close();
    die("Invalid sensor payload.");
}

// Low-water reservoir threshold: ultrasonic distance >= 20 cm marks tank low
$led1_status = ($distance < 20.0) ? 1 : 0;
$led2_status = ($distance >= 20.0) ? 1 : 0;
$status_air = ($distance < 20.0) ? 'CUKUP' : 'KURANG';

$stmt = $conn->prepare(
    "INSERT INTO data (temperature, humidity, distance, led1_status, led2_status, status_air) VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("dddiis", $temperature, $humidity, $distance, $led1_status, $led2_status, $status_air);

if ($stmt->execute()) {
    echo "New record created successfully";
} else {
    http_response_code(500);
    echo "Insert failed.";
}

$stmt->close();
$conn->close();
?>
