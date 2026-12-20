<?php
header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $hewan_id     = intval($data['hewan_id'] ?? 0);
    $keluhan_asli = $conn->real_escape_string($data['keluhan_asli'] ?? '');
    $ringkasan_ai = $conn->real_escape_string($data['ringkasan_ai'] ?? '');
    $urgensi      = $conn->real_escape_string($data['urgensi'] ?? 'rendah');

    if (!$hewan_id || !$keluhan_asli) {
        http_response_code(400);
        echo json_encode(['status' => false, 'message' => 'Hewan dan keluhan wajib diisi']);
        exit;
    }

    $sql = "INSERT INTO kunjungan (hewan_id, keluhan_asli, ringkasan_ai, urgensi, status) 
            VALUES ($hewan_id, '$keluhan_asli', '$ringkasan_ai', '$urgensi', 'menunggu')";
    if ($conn->query($sql)) {
        echo json_encode(['status' => true, 'message' => 'Kunjungan berhasil didaftarkan ke antrean']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => 'Gagal mendaftarkan kunjungan']);
    }

} elseif ($method === 'PUT' || $method === 'PATCH') {
    $data   = json_decode(file_get_contents('php://input'), true);
    $id     = intval($data['id'] ?? 0);
    $status = $conn->real_escape_string($data['status'] ?? '');

    if (!in_array($status, ['menunggu', 'diperiksa', 'selesai', 'batal'])) {
        http_response_code(400);
        echo json_encode(['status' => false, 'message' => 'Status tidak valid']);
        exit;
    }

    $sql = "UPDATE kunjungan SET status = '$status' WHERE id = $id";
    if ($conn->query($sql)) {
        echo json_encode(['status' => true, 'message' => "Status kunjungan diperbarui menjadi $status"]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => 'Gagal memperbarui status']);
    }
} elseif ($method === 'DELETE') {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Data kunjungan tidak boleh dihapus! Gunakan status batal.']);
}
?>