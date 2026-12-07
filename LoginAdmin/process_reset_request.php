<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Anda HARUS menginstal PHPMailer, misalnya via Composer
// require 'vendor/autoload.php';
require 'config.php';

// **PERINGATAN**: Bagian PHPMailer di bawah ini adalah CONTOH.
// Anda PERLU mengkonfigurasi $mail->Username dan $mail->Password
// dan memastikan PHPMailer terinstal. Jika tidak, link tidak akan terkirim.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: reset_password.php");
    exit();
}

$email = $_POST['email'];

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: reset_password.php?error=Email tidak ditemukan");
    exit();
}

$token = bin2hex(random_bytes(32));
$expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

$stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
$stmt_delete->bind_param("s", $email);
$stmt_delete->execute();
$stmt_delete->close();

$stmt_insert = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
$stmt_insert->bind_param("sss", $email, $token, $expires);

if (!$stmt_insert->execute()) {
    header("Location: reset_password.php?error=Gagal membuat token, coba lagi");
    exit();
}
$stmt_insert->close();

// === AWAL BAGIAN PENGIRIMAN EMAIL (MEMERLUKAN PHPMailer) ===
// Ganti 'http://localhost/path_ke_folder_login/' dengan URL Anda
$resetLink = "http://localhost/Co-Workingspace/Login/reset_form.php?token=" . $token;

/* // UNCOMMENT JIKA PHPMailer SIAP DIGUNAKAN
require 'vendor/autoload.php'; // Atau path ke PHPMailer manual
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; // Ganti dengan host SMTP Anda
    $mail->SMTPAuth   = true;
    $mail->Username   = 'emailanda@gmail.com'; // GANTI
    $mail->Password   = 'password_aplikasi_anda'; // GANTI
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom('no-reply@domain.com', 'Sistem');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Reset Password Anda';
    $mail->Body    = "Klik link berikut untuk reset: <a href='$resetLink'>$resetLink</a>";

    $mail->send();
    header("Location: reset_password.php?success=Link reset telah dikirim ke email Anda.");

} catch (Exception $e) {
    header("Location: reset_password.php?error=Gagal mengirim email. Error: {$mail->ErrorInfo}");
}
*/ // === AKHIR BAGIAN PENGIRIMAN EMAIL ===

// **UNTUK SEKARANG (JIKA EMAIL BELUM SIAP)**: Tampilkan link di layar (TIDAK AMAN untuk produksi)
echo "<h3>EMAIL BELUM DIKONFIGURASI</h3>";
echo "<p>Untuk mereset password, silakan klik link ini (dalam aplikasi nyata, ini akan dikirim via email):</p>";
echo "<p><a href='$resetLink'>$resetLink</a></p>";
echo "<p><a href='login.php'>Kembali ke Login</a></p>";


$conn->close();
?>