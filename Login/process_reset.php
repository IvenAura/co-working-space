<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Sesuaikan path jika Anda tidak menggunakan Composer
require 'vendor/autoload.php'; 
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: reset_password.php");
    exit();
}

$email = $_POST['email'];

// Cek email
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Email tidak ditemukan!'); window.location.href = 'reset_password.php';</script>";
    exit();
}

// Buat token dan waktu kedaluwarsa
$token = bin2hex(random_bytes(32)); // Token lebih panjang
$expires = date("Y-m-d H:i:s", strtotime("+1 hour")); // 1 jam

// Hapus token lama jika ada
$stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
$stmt_delete->bind_param("s", $email);
$stmt_delete->execute();
$stmt_delete->close();


// Simpan token baru ke tabel reset
$stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $email, $token, $expires);

if (!$stmt->execute()) {
     echo "<script>alert('Gagal menyimpan token reset!'); window.location.href = 'reset_password.php';</script>";
     exit();
}
$stmt->close();


// Kirim email menggunakan PHPMailer
$mail = new PHPMailer(true);

try {
    // Pengaturan Server SMTP (HARUS DIGANTI DENGAN KREDENSIAL ASLI)
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com'; // Ganti dengan host SMTP Anda
    $mail->SMTPAuth   = true;
    $mail->Username   = 'emailanda@gmail.com'; // GANTI: Alamat email Anda
    $mail->Password   = 'password_aplikasi_anda'; // GANTI: Password Aplikasi Gmail (bukan password login biasa)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Gunakan SMTPS
    $mail->Port       = 465; // Port untuk SMTPS

    // Penerima
    $mail->setFrom('no-reply@yourdomain.com', 'Sistem Reset Password'); // Ganti
    $mail->addAddress($email);

    // Konten Email
    // Ganti 'localhost/nama_folder_projek' dengan URL asli Anda
    $resetLink = "http://localhost/Co-Workingspace/reset_form.php?token=" . $token; 
    $mail->isHTML(true);
    $mail->Subject = 'Reset Password Akun Anda';
    $mail->Body    = "Halo,<br><br>Anda menerima email ini karena ada permintaan untuk mereset password akun Anda.<br>" .
                     "Silakan klik link berikut untuk membuat password baru:<br>" .
                     "<a href='$resetLink'>$resetLink</a><br><br>" .
                     "Link ini akan kedaluwarsa dalam 1 jam.<br><br>" .
                     "Jika Anda tidak meminta reset password, abaikan email ini.<br><br>" .
                     "Terima kasih.";
    $mail->AltBody = "Untuk mereset password, salin dan tempel link ini di browser Anda: $resetLink";

    $mail->send();
    echo "<script>alert('Link reset password telah dikirim ke email Anda. Silakan periksa inbox atau folder spam Anda.'); window.location.href = 'login.php';</script>";

} catch (Exception $e) {
    // Jika email gagal dikirim, beri tahu pengguna (dan idealnya log error)
    error_log("Email gagal dikirim: {$mail->ErrorInfo}");
    echo "<script>alert('Gagal mengirim email reset. Coba lagi nanti atau hubungi admin. Error: {$mail->ErrorInfo}'); window.location.href = 'reset_password.php';</script>";
}

$conn->close();
?>
