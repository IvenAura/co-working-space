<?php
include 'config.php';

$result = [];

// Komunitas & UMKM
$sql1 = "SELECT * FROM komunitas";  // Gantilah nama tabel sesuai database
$res1 = $conn->query($sql1);
$komunitas = [];
while($row = $res1->fetch_assoc()) {
    $komunitas[] = $row;
}
$result['komunitas'] = $komunitas;

// Reservasi
$sql2 = "SELECT * FROM reservasi"; // Ganti sesuai nama tabel
$res2 = $conn->query($sql2);
$reservasi = [];
while($row = $res2->fetch_assoc()) {
    $reservasi[] = $row;
}
$result['reservasi'] = $reservasi;

// Berita
$sql3 = "SELECT * FROM berita"; // Ganti sesuai nama tabel
$res3 = $conn->query($sql3);
$berita = [];
while($row = $res3->fetch_assoc()) {
    $berita[] = $row;
}
$result['berita'] = $berita;

header('Content-Type: application/json');
echo json_encode($result);
?>

{
  "komunitas": [...],
  "reservasi": [...],
  "berita": [...],
  "galeri": [
    {
      "judul": "Foto Acara",
      "tipe_media": "foto",
      "file_media": "uploads/foto1.jpg",
      "tanggal_upload": "2024-05-10"
    },
    {
      "judul": "Video Kegiatan",
      "tipe_media": "video",
      "file_media": "uploads/video1.mp4",
      "tanggal_upload": "2024-05-11"
    }
  ]
}