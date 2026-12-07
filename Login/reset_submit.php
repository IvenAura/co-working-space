<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// Validasi input
if (empty($token) || empty($password) || empty($confirm)) {
    echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
    exit();
}

// Validasi password cocok
if ($password !== $confirm) {
    echo "<script>alert('Password tidak cocok!'); window.history.back();</script>";
    exit();
}

// Cari email berdasarkan token dan pastikan belum kedaluwarsa
$stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Token tidak valid atau sudah kedaluwarsa. Silakan minta link reset baru.'); window.location.href = 'reset_password.php';</script>";
    $stmt->close();
    $conn->close();
    exit();
}

$reset_data = $result->fetch_assoc();
$email = $reset_data['email'];
$stmt->close();

// Hash password baru
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Update password di tabel users
$stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt_update->bind_param("ss", $hashed_password, $email);

if ($stmt_update->execute()) {
    // Hapus token yang sudah digunakan
    $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
    $stmt_delete->bind_param("s", $email);
    $stmt_delete->execute();
    $stmt_delete->close();

    echo "<script>alert('Password berhasil direset! Silakan login dengan password baru.'); window.location.href = 'login.php';</script>";
} else {
    echo "<script>alert('Gagal mereset password. Coba lagi nanti.'); window.history.back();</script>";
}

$stmt_update->close();
$conn->close();
?>