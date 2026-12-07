<?php
include '../koneksi.php'; // Pastikan koneksi database benar
session_start();

function simpanFile($inputName, $folder, $allowedTypes) {
    $file = $_FILES[$inputName];
    $tmpName = $file['tmp_name'];
    $fileName = uniqid() . '_' . basename($file['name']);
    $targetPath = $folder . '/' . $fileName;

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $mimeType = mime_content_type($tmpName);
    $validMime = [
        'image/jpeg', 'image/png', 'image/webp', 'application/pdf'
    ];

    if (!in_array($mimeType, $validMime)) {
        return null;
    }

    if (move_uploaded_file($tmpName, $targetPath)) {
        return $targetPath;
    }

    return null;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $namaKomunitas    = $_POST["namaKomunitas"];
    $deskripsi        = $_POST["deskripsi"];
    $teleponKomunitas = $_POST["teleponKomunitas"];
    $emailKomunitas   = $_POST["emailKomunitas"];
    $situs            = $_POST["situs"];
    $jumlahAnggota    = $_POST["jumlahAnggota"];
    $namaKetua        = $_POST["namaKetua"];
    $emailKetua       = $_POST["emailKetua"];
    $teleponKetua     = $_POST["teleponKetua"];

    $logoPath         = simpanFile("logo", "uploads/logo", ["jpg", "jpeg", "png", "webp"]);
    $identitasPath    = simpanFile("Fotoidentitas", "uploads/identitas", ["jpg", "jpeg", "png", "pdf"]);
    $dataAnggotaPath  = simpanFile("dataAnggota", "uploads/anggota", ["pdf"]);

    if (!$logoPath || !$identitasPath || !$dataAnggotaPath) {
        echo "<script>alert('Upload file gagal atau format salah!'); history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO komunitas (nama_komunitas, deskripsi, logo, telepon_komunitas, email_komunitas, situs, jumlah_anggota, nama_ketua, email_ketua, telepon_ketua, identitas, data_anggota)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssisssss", $namaKomunitas, $deskripsi, $logoPath, $teleponKomunitas, $emailKomunitas, $situs, $jumlahAnggota, $namaKetua, $emailKetua, $teleponKetua, $identitasPath, $dataAnggotaPath);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='admin/komunitas_list.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan data.'); history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
