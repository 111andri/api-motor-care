<?php
header("Content-Type: application/json; charset=UTF-8");

// 1. IMPORT DAN INISIALISASI DATABASE PDO
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Pastikan method yang digunakan adalah GET
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // Validasi parameter id_user dari Android
    if (isset($_GET['id_user']) && !empty($_GET['id_user'])) {
        $id_user = $_GET['id_user'];

        try {
            // A. HITUNG JUMLAH MOTOR USER
            // Menghitung baris berdasarkan id_user pada tabel 'motor' sesuai skema SQL kamu
            $query_motor = "SELECT COUNT(*) as total FROM motor WHERE id_user = :id_user";
            $stmt_motor = $db->prepare($query_motor);
            $stmt_motor->bindParam(":id_user", $id_user);
            $stmt_motor->execute();
            $row_motor = $stmt_motor->fetch(PDO::FETCH_ASSOC);
            $jumlah_motor = (int)$row_motor['total'];

            // B. HITUNG TOTAL RIWAYAT DIAGNOSA USER
            // Menghitung baris berdasarkan id_user pada tabel 'diagnosa' sesuai skema SQL kamu
            $query_riwayat = "SELECT COUNT(*) as total FROM diagnosa WHERE id_user = :id_user";
            $stmt_riwayat = $db->prepare($query_riwayat);
            $stmt_riwayat->bindParam(":id_user", $id_user);
            $stmt_riwayat->execute();
            $row_riwayat = $stmt_riwayat->fetch(PDO::FETCH_ASSOC);
            $total_diagnosa = (int)$row_riwayat['total'];

            // Kirim respon sukses ke Android Studio
            echo json_encode([
                "status" => "success",
                "message" => "Data statistik berhasil dimuat",
                "jumlah_motor" => $jumlah_motor,
                "total_diagnosa" => $total_diagnosa
            ]);
        } catch (PDOException $e) {
            echo json_encode([
                "status" => "error",
                "message" => "Gagal mengeksekusi query database: " . $e->getMessage()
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
