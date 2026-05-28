<?php
// db.php - Database Connection Configuration for Clinic Database System
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'clinicdatabasesystem'; // ✅ Naka-set na sa imong saktong db name

$conn = new mysqli($host, $user, $pass, $dbname);

// Susiha kung nakakonektar ba og sakto
if ($conn->connect_error) {
    die("Dili makakonektar sa database: " . $conn->connect_error);
}

// I-set ang charset ngadto sa utf8mb4 para sa hapsay nga text rendering
$conn->set_charset("utf8mb4");
?>