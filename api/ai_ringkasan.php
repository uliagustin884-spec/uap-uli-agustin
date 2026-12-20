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

$prompt = "Ringkas keluhan hewan berikut menjadi 1-2 kalimat singkat dan usulkan urgensi (rendah, sedang, atau darurat). Dilarang menyebut obat atau diagnosis. Balas HANYA dengan JSON murni format: {\"ringkasan\": \"...\", \"urgensi\": \"rendah|sedang|darurat\"}. Keluhan: " . $keluhan;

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
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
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
        'message' => 'AI sedang tidak tersedia (HTTP ' . $httpCode . '). Silakan pilih urgensi secara manual.',
        'data' => ['ringkasan' => $keluhan, 'urgensi' => 'sedang']
    ]);
    exit;
}

$result = json_decode($response, true);
$content = $result['choices'][0]['message']['content'] ?? '';

if (preg_match('/\{.*\}/s', $content, $matches)) {
    $parsed = json_decode($matches[0], true);
} else {
    $parsed = null;
}

if ($parsed && isset($parsed['ringkasan'], $parsed['urgensi'])) {
    $urg = strtolower(trim($parsed['urgensi']));
    if (!in_array($urg, ['rendah', 'sedang', 'darurat'])) $urg = 'sedang';
    echo json_encode([
        'status' => true,
        'data' => [
            'ringkasan' => trim($parsed['ringkasan']),
            'urgensi' => $urg
        ]
    ]);
} else {
    $urgAuto = 'sedang';
    if (preg_match('/darurat/i', $content)) $urgAuto = 'darurat';
    elseif (preg_match('/rendah/i', $content)) $urgAuto = 'rendah';

    $cleanText = trim(preg_replace('/```json|```|\{|\}|"ringkasan"|"urgensi"/', '', $content));
    echo json_encode([
        'status' => true,
        'data' => [
            'ringkasan' => $cleanText ?: $keluhan,
            'urgensi' => $urgAuto
        ]
    ]);
}
?>