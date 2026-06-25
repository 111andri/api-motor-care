<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Membaca input JSON dari Android
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_user) && !empty($data->nama) && !empty($data->email) && !empty($data->username)) {

    // Query untuk update data pengguna
    $query = "UPDATE users SET nama = :nama, email = :email, username = :username WHERE id_user = :id_user";
    $stmt = $db->prepare($query);

    // Bind data
    $stmt->bindParam(":nama", $data->nama);
    $stmt->bindParam(":email", $data->email);
    $stmt->bindParam(":username", $data->username);
    $stmt->bindParam(":id_user", $data->id_user);

    if ($stmt->execute()) {
        echo json_encode(array("status" => true, "message" => "Profil berhasil diperbarui."));
    } else {
        echo json_encode(array("status" => false, "message" => "Gagal memperbarui profil."));
    }
} else {
    echo json_encode(array("status" => false, "message" => "Data tidak boleh kosong."));
}