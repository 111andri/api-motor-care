<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_user) && !empty($data->merk) && !empty($data->tipe)) {
    $query = "INSERT INTO motor SET id_user=:id_user, merk=:merk, tipe=:tipe, tahun=:tahun, nomor_plat=:nomor_plat";
    $stmt = $db->prepare($query);

    $stmt->bindParam(":id_user", $data->id_user);
    $stmt->bindParam(":merk", $data->merk);
    $stmt->bindParam(":tipe", $data->tipe);
    $stmt->bindParam(":tahun", $data->tahun);
    $stmt->bindParam(":nomor_plat", $data->nomor_plat);

    if ($stmt->execute()) {
        echo json_encode(array("status" => true, "message" => "Motor berhasil ditambahkan."));
    } else {
        echo json_encode(array("status" => false, "message" => "Gagal menambahkan motor."));
    }
} else {
    echo json_encode(array("status" => false, "message" => "Data tidak lengkap."));
}