<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$id_user = isset($_GET['id_user']) ? $_GET['id_user'] : die();

$query = "SELECT d.tanggal_diagnosa, m.merk, m.tipe, m.nomor_plat, k.nama_kerusakan, k.tingkat_kerusakan, k.estimasi_biaya_min, k.estimasi_biaya_max 
          FROM diagnosa d
          JOIN motor m ON d.id_motor = m.id_motor
          JOIN kerusakan k ON d.id_kerusakan = k.id_kerusakan
          WHERE d.id_user = :id_user 
          ORDER BY d.tanggal_diagnosa DESC";

$stmt = $db->prepare($query);
$stmt->bindParam(":id_user", $id_user);
$stmt->execute();
$riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array("status" => true, "riwayat" => $riwayat));