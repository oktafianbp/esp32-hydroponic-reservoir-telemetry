<?php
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

// Mendapatkan data dari ESP32
$temperature = $_POST['temperature'];
$humidity = $_POST['humidity'];
$distance = $_POST['distance'];

// Menentukan status LED dan status air berdasarkan jarak
$led1_status = $distance < 20 ? 1 : 0;
$led2_status = $distance >= 20 ? 1 : 0;
$status_air = $distance < 20 ? 'CUKUP' : 'KURANG';

// Menyimpan data ke tabel menggunakan prepared statement
// (versi asli membangun query lewat string concatenation langsung,
// yang rentan terhadap SQL injection dari parameter POST manapun)
$stmt = $conn->prepare(
    "INSERT INTO data (temperature, humidity, distance, led1_status, led2_status, status_air)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("dddiis", $temperature, $humidity, $distance, $led1_status, $led2_status, $status_air);

if ($stmt->execute()) {
    echo "New record created successfully";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
