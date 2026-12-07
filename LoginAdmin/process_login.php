<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    header("Location: login.php?error=Email dan password wajib diisi");
    exit();
}

// === TAHAP 1: COBA LOGIN SEBAGAI ADMIN ===
$stmt_admin = $conn->prepare("SELECT id_admin, nama_admin, email_admin, kata_sandi FROM admin WHERE email_admin = ?");
if (!$stmt_admin) {
    header("Location: login.php?error=Database error (admin)");
    exit();
}
$stmt_admin->bind_param("s", $email);
$stmt_admin->execute();
$result_admin = $stmt_admin->get_result();

if ($result_admin->num_rows === 1) {
    $admin = $result_admin->fetch_assoc();

    // Verifikasi password admin (ASUMSI SUDAH DI-HASH)
    if (password_verify($password, $admin['kata_sandi'])) {
        // Login ADMIN Berhasil
        $_SESSION['user_id'] = $admin['id_admin'];
        $_SESSION['user_name'] = $admin['nama_admin'];
        $_SESSION['user_email'] = $admin['email_admin'];
        $_SESSION['user_role'] = 'admin'; // Set role sebagai admin

        // Log aktivitas
        $stmt_log = $conn->prepare("INSERT INTO log_aktivitas (user_email, aksi) VALUES (?, 'login')");
        if ($stmt_log) {
            $stmt_log->bind_param("s", $email);
            $stmt_log->execute();
            $stmt_log->close();
        }

        // Arahkan ke Panel Admin
        header("Location: ../Dashboard_Panel_Admin/Panel.php");
        $stmt_admin->close();
        $conn->close();
        exit();
    }
    // Jika password admin salah, kita biarkan lanjut untuk cek sebagai user
}
$stmt_admin->close();

// === TAHAP 2: JIKA BUKAN ADMIN, COBA LOGIN SEBAGAI USER ===
$stmt_user = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
if (!$stmt_user) {
    header("Location: login.php?error=Database error (user)");
    exit();
}
$stmt_user->bind_param("s", $email);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows === 1) {
    $user = $result_user->fetch_assoc();

    // Verifikasi password user
    if (password_verify($password, $user['password'])) {
        // Login USER Berhasil
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = 'user'; // Set role sebagai user

        // Log aktivitas
        $stmt_log = $conn->prepare("INSERT INTO log_aktivitas (user_email, aksi) VALUES (?, 'login')");
        if ($stmt_log) {
            $stmt_log->bind_param("s", $email);
            $stmt_log->execute();
            $stmt_log->close();
        }

        // Arahkan ke Halaman Home
        header("Location: ../Home/home.php");
        $stmt_user->close();
        $conn->close();
        exit();
    }
}
$stmt_user->close();

// === TAHAP 3: JIKA KEDUANYA GAGAL ===
header("Location: login.php?error=Email atau password salah.");
$conn->close();
exit();
?>