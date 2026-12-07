<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit();
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// Validasi input
if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
    header("Location: register.php?error=Semua field wajib diisi");
    exit();
}

if ($password !== $confirm) {
    header("Location: register.php?error=Konfirmasi password tidak cocok");
    exit();
}

// Cek email pakai prepared statement
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    header("Location: register.php?error=Email sudah terdaftar");
    $stmt->close();
    $conn->close();
    exit();
}
$stmt->close();

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert user pakai prepared statement
$stmt_insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt_insert->bind_param("sss", $name, $email, $hashed);

if ($stmt_insert->execute()) {
    header("Location: login.php?success=Registrasi berhasil! Silakan login.");
} else {
    header("Location: register.php?error=Registrasi gagal, coba lagi.");
}

$stmt_insert->close();
$conn->close();
?>