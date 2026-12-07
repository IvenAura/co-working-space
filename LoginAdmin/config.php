<?php
// config.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kominfo";

$conn = new mysqli($host, $user, $pass, $db);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Atur charset ke utf8mb4 (disarankan)
$conn->set_charset("utf8mb4");

?>