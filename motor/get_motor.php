<?php
header("Content-Type: application/json; charset=UTF-8");

// 1. IMPORT KONEKSI DATABASE
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Pastikan method yang digunakan adalah GET
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // Validasi apakah parameter id_user dikirim dari Android
    if (isset($_GET['id_user']) && !empty($_GET['id_user'])) {
        $id_user = $_GET['id_user'];

        try {
            // Query mengambil semua kolom dari tabel motor berdasarkan id_user
            $query = "SELECT id_motor, id_user, merk, tipe, tahun, nomor_plat 
                      FROM motor WHERE id_user = :id_user ORDER BY id_motor DESC";

            $stmt = $db->prepare($query);
            $stmt->bindParam(":id_user", $id_user);
            $stmt->execute();

            // Mengambil semua data baris menjadi array assosiatif
            $daftar_motor = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Jika datanya ada (lebih dari 0)
            if (count($daftar_motor) > 0) {
                echo json_encode([
                    "status" => "success",
                    "message" => "Data motor berhasil ditemukan",
                    "data" => $daftar_motor
                ]);
            } else {
                echo json_encode([
                    "status" => "success",
                    "message" => "Belum ada motor yang terdaftar",
                    "data" => []
                ]);
            }
        } catch (PDOException $e) {
            echo json_encode([
                "status" => "error",
                "message" => "Gagal mengambil data dari database: " . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Parameter id_user tidak boleh kosong"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Method tidak diizinkan. Gunakan GET"
    ]);
}
