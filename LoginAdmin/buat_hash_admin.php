<?php
// Ganti 'PasswordAdminRahasia' dengan password yang Anda inginkan
$passwordAdmin = 'PasswordAdminRahasia'; 

$hashedPassword = password_hash($passwordAdmin, PASSWORD_DEFAULT);

echo "Password Asli: " . htmlspecialchars($passwordAdmin) . "<br>";
echo "Password Hashed: " . htmlspecialchars($hashedPassword) . "<br><br>";
echo "Salin HASHED password di atas dan masukkan ke kolom 'kata_sandi' di tabel 'admin' Anda menggunakan phpMyAdmin atau query SQL.";

?>