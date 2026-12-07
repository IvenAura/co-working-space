<?php
require 'config.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// Validasi input
if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
    echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
    exit();
}

// Validasi password cocok
if ($password !== $confirm) {
    echo "<script>alert('Password tidak cocok!'); window.history.back();</script>";
    exit();
}

// Cek apakah email sudah digunakan di tabel users
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "<script>alert('Email sudah terdaftar!'); window.history.back();</script>";
    exit();
}
$stmt->close();

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Simpan user baru
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href = 'login.php';</script>";
} else {
    echo "<script>alert('Terjadi kesalahan saat registrasi!'); window.history.back();</script>";
}
?>








