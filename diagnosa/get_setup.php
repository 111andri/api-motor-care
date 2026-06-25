<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$id_user = isset($_GET['id_user']) ? $_GET['id_user'] : die();

// Ambil Motor User
$query_motor = "SELECT * FROM motor WHERE id_user = :id_user";
$stmt_m = $db->prepare($query_motor);
$stmt_m->bindParam(":id_user", $id_user);
$stmt_m->execute();
$list_motor = $stmt_m->fetchAll(PDO::FETCH_ASSOC);

// Ambil Semua Gejala
$query_gejala = "SELECT * FROM gejala ORDER BY kode_gejala ASC";
$stmt_g = $db->prepare($query_gejala);
$stmt_g->execute();
$list_gejala = $stmt_g->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array(
    "status" => true,
    "motor" => $list_motor,
    "gejala" => $list_gejala
));