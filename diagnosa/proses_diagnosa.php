<?php
header("Content-Type: application/json");
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

// $data berisi: id_user, id_motor, dan array id_gejala (e.g. [1, 3, 5])
if (!empty($data->id_user) && !empty($data->id_motor) && !empty($data->gejala_dipilih)) {

    $gejala_user = $data->gejala_dipilih; // Array ID Gejala

    // 1. Ambil semua kerusakan beserta rule gejalanya
    $query = "SELECT id_kerusakan, id_gejala FROM rule_diagnosa";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $rules = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $rules[$row['id_kerusakan']][] = $row['id_gejala'];
    }

    $hasil_analisis = [];

    // 2. Hitung persentase kecocokan tiap kerusakan
    foreach ($rules as $id_kerusakan => $gejala_rules) {
        $cocok = array_intersect($gejala_user, $gejala_rules);
        $jumlah_cocok = count($cocok);
        $total_rule_gejala = count($gejala_rules);

        if ($jumlah_cocok > 0) {
            $persentase = ($jumlah_cocok / $total_rule_gejala) * 100;
            $hasil_analisis[] = [
                "id_kerusakan" => $id_kerusakan,
                "persentase" => round($persentase, 2)
            ];
        }
    }

    // 3. Urutkan dari persentase tertinggi
    usort($hasil_analisis, function ($a, $b) {
        return $b['persentase'] <=> $a['persentase'];
    });

    // Ambil maksimal 3 teratas
    $hasil_top3 = array_slice($hasil_analisis, 0, 3);

    if (count($hasil_top3) > 0) {
        // Kerusakan Utama adalah indeks ke-0
        $kerusakan_utama_id = $hasil_top3[0]['id_kerusakan'];

        // 4. Simpan ke tabel diagnosa (Riwayat)
        $query_save = "INSERT INTO diagnosa SET id_user=:id_user, id_motor=:id_motor, id_kerusakan=:id_kerusakan";
        $stmt_save = $db->prepare($query_save);
        $stmt_save->bindParam(":id_user", $data->id_user);
        $stmt_save->bindParam(":id_motor", $data->id_motor);
        $stmt_save->bindParam(":id_kerusakan", $kerusakan_utama_id);
        $stmt_save->execute();
        $id_diagnosa_baru = $db->lastInsertId();

        // 5. Simpan detail gejala yang dialami ke detail_diagnosa
        foreach ($gejala_user as $id_gej) {
            $query_det = "INSERT INTO detail_diagnosa SET id_diagnosa=:id_id, id_gejala=:id_gej";
            $stmt_det = $db->prepare($query_det);
            $stmt_det->bindParam(":id_id", $id_diagnosa_baru);
            $stmt_det->bindParam(":id_gej", $id_gej);
            $stmt_det->execute();
        }

        // 6. Tarik data detail kerusakan dari DB untuk direspon ke Android
        $response_kerusakan = [];
        foreach ($hasil_top3 as $key => $item) {
            $q_kerusakan = "SELECT * FROM kerusakan WHERE id_kerusakan = :id";
            $st_k = $db->prepare($q_kerusakan);
            $st_k->bindParam(":id", $item['id_kerusakan']);
            $st_k->execute();
            $detail_k = $st_k->fetch(PDO::FETCH_ASSOC);

            $detail_k['persentase'] = $item['persentase'];
            $detail_k['peran'] = ($key == 0) ? "Kerusakan Utama" : "Kemungkinan Kerusakan Lain";
            $response_kerusakan[] = $detail_k;
        }

        echo json_encode(array("status" => true, "hasil" => $response_kerusakan));
    } else {
        echo json_encode(array("status" => false, "message" => "Tidak ditemukan kerusakan yang cocok dengan gejala tersebut."));
    }
} else {
    echo json_encode(array("status" => false, "message" => "Data tidak lengkap."));
}