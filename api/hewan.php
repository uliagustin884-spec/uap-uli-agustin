<?php
header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $q = $conn->real_escape_string($_GET['q'] ?? '');
    $sql = "SELECT * FROM hewan WHERE nama_hewan LIKE '%$q%' OR no_hp LIKE '%$q%' ORDER BY id DESC";
    $res = $conn->query($sql);
    $list = [];
    while ($row = $res->fetch_assoc()) {
        $hid = $row['id'];
        $riwayat = [];
        $r_res = $conn->query("SELECT * FROM kunjungan WHERE hewan_id = $hid ORDER BY waktu_datang DESC");
        while ($r = $r_res->fetch_assoc()) {
            $riwayat[] = $r;
        }
        $row['riwayat'] = $riwayat;
        $list[] = $row;
    }
    echo json_encode(['status' => true, 'data' => $list]);

} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $nama_hewan   = $conn->real_escape_string($data['nama_hewan'] ?? '');
    $jenis        = $conn->real_escape_string($data['jenis'] ?? '');
    $umur         = $conn->real_escape_string($data['umur'] ?? '');
    $nama_pemilik = $conn->real_escape_string($data['nama_pemilik'] ?? '');
    $no_hp        = $conn->real_escape_string($data['no_hp'] ?? '');

    if (!$nama_hewan || !$jenis || !$nama_pemilik || !$no_hp) {
        http_response_code(400);
        echo json_encode(['status' => false, 'message' => 'Semua data hewan dan pemilik wajib diisi']);
        exit;
    }

    $sql = "INSERT INTO hewan (nama_hewan, jenis, umur, nama_pemilik, no_hp) 
            VALUES ('$nama_hewan', '$jenis', '$umur', '$nama_pemilik', '$no_hp')";
    if ($conn->query($sql)) {
        echo json_encode(['status' => true, 'message' => 'Data hewan berhasil disimpan', 'id' => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data hewan']);
    }
}
?>