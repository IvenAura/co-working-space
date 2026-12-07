<?php
session_start(); // Mulai sesi untuk mengaksesnya
require 'config.php'; // Hubungkan ke DB (untuk log jika perlu)

// Log aktivitas logout jika user login
if (isset($_SESSION['user_email'])) {
    $email = $_SESSION['user_email'];
    $stmt_log = $conn->prepare("INSERT INTO log_aktivitas (user_email, aksi) VALUES (?, 'logout')");
    if ($stmt_log) {
        $stmt_log->bind_param("s", $email);
        $stmt_log->execute();
        $stmt_log->close();
    } else {
         error_log("Gagal menyiapkan statement log logout: " . $conn->error);
    }
}

// Hapus semua variabel sesi
$_SESSION = array();

// Hancurkan cookie sesi (jika ada)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan sesi sepenuhnya
session_destroy();

// Tutup koneksi database
$conn->close();

// Arahkan ke halaman Home (index.html di dalam folder Home)
header("Location: ../Home/index.html");
exit(); // Pastikan script berhenti setelah redirect
?>