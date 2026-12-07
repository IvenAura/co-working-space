<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// Validasi
if (empty($token) || empty($password) || empty($confirm)) {
    header("Location: reset_form.php?token=$token&error=Semua field wajib diisi");
    exit();
}

if ($password !== $confirm) {
    header("Location: reset_form.php?token=$token&error=Password tidak cocok");
    exit();
}

// Cek token
$stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: login.php?error=Token tidak valid atau kedaluwarsa.");
    exit();
}

$data = $result->fetch_assoc();
$email = $data['email'];
$stmt->close();

// Hash & Update password
$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt_update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt_update->bind_param("ss", $hashed, $email);

if ($stmt_update->execute()) {
    // Hapus token
    $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
    $stmt_delete->bind_param("s", $email);
    $stmt_delete->execute();
    $stmt_delete->close();

    header("Location: login.php?success=Password berhasil diubah. Silakan login.");
} else {
    header("Location: reset_form.php?token=$token&error=Gagal update password.");
}

$stmt_update->close();
$conn->close();
?>