<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/database.php';
include_once '../objects/user.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Mengambil data input JSON (karena Retrofit mengirimkan body JSON secara default)
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nama) && !empty($data->email) && !empty($data->username) && !empty($data->password)) {
    $user->nama = $data->nama;
    $user->email = $data->email;
    $user->username = $data->username;
    $user->password = $data->password;

    if ($user->isUsernameOrEmailExists()) {
        http_response_code(400);
        echo json_encode(array("status" => false, "message" => "Username atau Email sudah terdaftar."));
    } else {
        if ($user->register()) {
            http_response_code(201);
            echo json_encode(array("status" => true, "message" => "Registrasi berhasil!"));
        } else {
            http_response_code(500);
            echo json_encode(array("status" => false, "message" => "Gagal meregistrasi user."));
        }
    }
} else {
    http_response_code(400);
    echo json_encode(array("status" => false, "message" => "Data tidak lengkap."));
}