<?php
header('Content-Type: application/json');
require_once '../config.php';

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$keluhan = trim($data['keluhan'] ?? '');

if (empty($keluhan)) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Keluhan tidak boleh kosong']);
    exit;
}

$prompt = "Ringkas keluhan hewan berikut menjadi maksimal 2 kalimat singkat dan usulkan tingkat urgensi (pilih salah satu: rendah, sedang, darurat). ATURAN KERAS: Dilarang memberikan diagnosis penyakit dan dilarang menyebut nama obat apapun. Balas HANYA dalam format JSON valid: {\"ringkasan\": \"...\", \"urgensi\": \"rendah|sedang|darurat\"}. Keluhan: " . $keluhan;

$payload = [
    'model' => OMNI_MODEL,
    'messages' => [
        ['role' => 'system', 'content' => 'Kamu adalah asisten resepsionis klinik hewan. Jawab hanya dengan JSON murni tanpa markdown.'],
        ['role' => 'user', 'content' => $prompt]
    ],
    'temperature' => 0.3
];

$ch = curl_init(OMNI_API_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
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
    echo json_encode([
        'status' => false,
        'fallback' => true,
        'message' => 'AI sedang tidak tersedia/offline. Silakan isi ringkasan dan pilih tingkat urgensi secara manual.',
        'data' => ['ringkasan' => $keluhan, 'urgensi' => 'sedang']
    ]);
    exit;
}

$result = json_decode($response, true);
$content = $result['choices'][0]['message']['content'] ?? '';
$content = preg_replace('/```json|```/', '', $content);
$parsed = json_decode(trim($content), true);

if ($parsed && isset($parsed['ringkasan'], $parsed['urgensi'])) {
    $urg = strtolower($parsed['urgensi']);
    if (!in_array($urg, ['rendah', 'sedang', 'darurat'])) $urg = 'sedang';
    echo json_encode([
        'status' => true,
        'data' => [
            'ringkasan' => $parsed['ringkasan'],
            'urgensi' => $urg
        ]
    ]);
} else {
    echo json_encode([
        'status' => false,
        'fallback' => true,
        'message' => 'Format AI tidak terbaca. Silakan pilih urgensi secara manual.',
        'data' => ['ringkasan' => $keluhan, 'urgensi' => 'sedang']
    ]);
}
?>