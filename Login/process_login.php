<?php
session_start();
require 'config.php'; // koneksi database

// Proses jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Cek user di tabel 'users'
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultUser = $stmt->get_result();

    if ($resultUser->num_rows === 1) {
        $user = $resultUser->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Login berhasil
            $_SESSION['user_type'] = 'user';
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            // Log aktivitas login
            $stmt_log = $conn->prepare("INSERT INTO log_aktivitas (user_email, aksi) VALUES (?, 'login')");
            if ($stmt_log) {
                $stmt_log->bind_param("s", $email);
                $stmt_log->execute();
                $stmt_log->close();
            } else {
                 error_log("Gagal menyiapkan statement log: " . $conn->error);
            }


            // Arahkan ke halaman home
            header("Location: home.php");
            exit();

        } else {
            // Password salah
            echo "<script>alert('Password salah!'); window.location.href = 'login.php';</script>";
            exit();
        }
    } else {
        // Email tidak ditemukan
        echo "<script>alert('Email tidak ditemukan!'); window.location.href = 'login.php';</script>";
        exit();
    }
    $stmt->close();
    $conn->close();

} else {
    // Jika tidak ada POST, redirect ke login
    header("Location: login.php");
    exit();
}
?>