<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../config.php';

function gagalAI($pesan, $kode = 502) {
    http_response_code($kode);
    echo json_encode([
        'status' => false,
        'message' => $pesan
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    $data = $_POST;
}

$keluhan = trim($data['keluhan'] ?? '');

if ($keluhan === '') {
    gagalAI('Keluhan tidak boleh kosong.', 400);
}

$prompt = "Kamu adalah asisten penilaian awal klinik hewan.

Analisis keluhan pemilik hewan berdasarkan makna,
konteks, tingkat keparahan, dan kombinasi gejala.

Pahami bahasa Indonesia sehari-hari, singkatan,
salah ketik, bahasa tidak baku, dan sinonim.

Jangan membatasi analisis pada contoh tertentu.
Keluhan baru harus dianalisis berdasarkan maknanya.

Kategori urgensi:
- rendah: keluhan ringan tanpa tanda bahaya.
- sedang: membutuhkan pemeriksaan tanpa tanda bahaya berat.
- darurat: kondisi berpotensi mengancam nyawa dan
  membutuhkan penanganan segera.

Kejang, tidak sadarkan diri, kesulitan bernapas berat,
perdarahan hebat, dan dugaan keracunan merupakan
contoh tanda bahaya.

Perhatikan konteks dan penyangkalan gejala.
Jangan mengarang gejala yang tidak disebutkan.
Jangan memberikan diagnosis pasti atau rekomendasi obat.

Jika informasi tidak cukup, gunakan perlu_penilaian.
Buat ringkasan singkat sesuai keluhan pemilik.

Balas HANYA dengan JSON valid tanpa markdown:
{\"ringkasan\":\"...\",\"urgensi\":\"rendah|sedang|darurat|perlu_penilaian\"}

Keluhan pemilik:
" . $keluhan;

$payload = [
    'model' => OMNI_MODEL,
    'messages' => [
        ['role' => 'user', 'content' => $prompt]
    ],
    'temperature' => 0.2
];

$ch = curl_init(OMNI_API_URL);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OMNI_API_KEY
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err = curl_error($ch);

curl_close($ch);

if ($err || $httpCode !== 200 || !$response) {
    gagalAI('Koneksi AI gagal. HTTP ' . $httpCode .
        '. Silakan pilih urgensi secara manual.');
}

$result = json_decode($response, true);
$content = $result['choices'][0]['message']['content'] ?? '';

if (!is_string($content) || trim($content) === '') {
    gagalAI('Respons AI kosong.');
}

$content = trim($content);
$content = preg_replace('/^```(?:json)?\s*/i', '', $content);
$content = preg_replace('/\s*```$/', '', $content);

$parsed = json_decode($content, true);

if (!is_array($parsed) ||
    !is_string($parsed['ringkasan'] ?? null) ||
    !is_string($parsed['urgensi'] ?? null)) {
    gagalAI('Format jawaban AI tidak valid.');
}

$ringkasan = trim($parsed['ringkasan']);
$urgensi = strtolower(trim($parsed['urgensi']));

if ($ringkasan === '' ||
    !in_array($urgensi,
        ['rendah', 'sedang', 'darurat', 'perlu_penilaian'],
        true)) {
    gagalAI('Hasil analisis AI tidak valid.');
}

echo json_encode([
    'status' => true,
    'data' => [
        'ringkasan' => $ringkasan,
        'urgensi' => $urgensi
    ]
], JSON_UNESCAPED_UNICODE);
?>