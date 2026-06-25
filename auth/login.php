<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/database.php';
include_once '../objects/user.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->username) && !empty($data->password)) {
    $user->username = $data->username;
    $user->password = $data->password;

    if ($user->login()) {
        http_response_code(200);
        echo json_encode(array(
            "status" => true,
            "message" => "Login berhasil!",
            "user" => array(
                "id_user" => $user->id_user,
                "nama" => $user->nama,
                "email" => $user->email,
                "username" => $user->username,
                "created_at" => $user->created_at
            )
        ));
    } else {
        http_response_code(401);
        echo json_encode(array("status" => false, "message" => "Username atau password salah."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("status" => false, "message" => "Data tidak lengkap."));
}