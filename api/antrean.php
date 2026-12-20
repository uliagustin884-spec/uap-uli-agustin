<?php
header('Content-Type: application/json');
require_once '../config.php';

$sql = "SELECT k.*, h.nama_hewan, h.jenis, h.umur, h.nama_pemilik, h.no_hp 
        FROM kunjungan k 
        JOIN hewan h ON k.hewan_id = h.id 
        WHERE k.status IN ('menunggu', 'diperiksa')
        ORDER BY 
            CASE WHEN k.urgensi = 'darurat' THEN 0 ELSE 1 END ASC,
            k.waktu_datang ASC,
            k.id ASC";

$res = $conn->query($sql);
$antrean = [];
while ($row = $res->fetch_assoc()) {
    $antrean[] = $row;
}

echo json_encode(['status' => true, 'data' => $antrean]);
?>