<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kominfo";

$conn = new mysqli($host, $user, $pass, $db);

$data = json_decode(file_get_contents("php://input"), true);

$id            = $data['id'];
$komunitas     = $data['komunitas'];
$ketua         = $data['ketua'];
$ruangan       = $data['ruangan'];
$keperluan     = $data['keperluan'];
$waktu_datang  = $data['waktu_mulai'];
$waktu_selesai = $data['waktu_selesai'];

$sql = "UPDATE reservasi SET komunitas=?, ketua=?, ruangan=?, keperluan=?, waktu_mulai=?, waktu_selesai=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssi", $komunitas, $ketua, $ruangan, $keperluan, $waktu_mulai, $waktu_selesai, $id);
$stmt->execute();

echo json_encode(["status" => "updated"]);
?>
