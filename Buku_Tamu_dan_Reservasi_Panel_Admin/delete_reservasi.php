<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kominfo";

$conn = new mysqli($host, $user, $pass, $db);

$id = $_POST['id'] ?? 0;

$sql = "DELETE FROM reservasi WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

echo json_encode(["status" => "success"]);
?>
