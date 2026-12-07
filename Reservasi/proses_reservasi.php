<?php
session_start();
include 'config.php'; // Pastikan untuk menghubungkan ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari formulir
    $id_komunitas = $_POST['id_komunitas'];
    $id_ruangan = $_POST['id_ruangan'];
    $keperluan = $_POST['keperluan'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $waktu_selesai = $_POST['waktu_selesai'];
    $nama_ketua = $_POST['nama_ketua'];
    $no_telepon = $_POST['no_telepon'];
    $status = 'pending'; // Status awal

    // Query untuk menyimpan data
    $sql = "INSERT INTO reservasi (id_komunitas, id_ruangan, keperluan, tanggal_mulai, waktu_mulai, tanggal_selesai, waktu_selesai, status, nama_ketua, no_telepon) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Menyiapkan pernyataan
    $stmt = $conn->prepare($sql);
    
    // Memperbaiki string definisi tipe
    $stmt->bind_param("iissssssss", $id_komunitas, $id_ruangan, $keperluan, $tanggal_mulai, $waktu_mulai, $tanggal_selesai, $waktu_selesai, $status, $nama_ketua, $no_telepon);

    // Menjalankan pernyataan
    if ($stmt->execute()) {
        // Jika berhasil, tampilkan pesan dan arahkan ke Buku Tamu
        echo "<script>
                alert('Reservasi berhasil dibuat!');
                window.location.href = '../project-buku-tamu/index.php'; 
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Menutup pernyataan dan koneksi
    $stmt->close();
    $conn->close();
}
?>
