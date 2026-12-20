<?php
header('Content-Type: application/json');
require_once '../config.php';

$data = json_decode(file_get_contents('php://input'), true);
$username = $conn->real_escape_string($data['username'] ?? $_POST['username'] ?? '');
$password = $conn->real_escape_string($data['password'] ?? $_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Username dan password wajib diisi']);
    exit;
}

$sql = "SELECT id, username, nama_lengkap FROM users WHERE username = '$username' AND password = '$password'";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    $user = $res->fetch_assoc();
    $_SESSION['user'] = $user;
    echo json_encode(['status' => true, 'message' => 'Login berhasil', 'data' => $user]);
} else {
    http_response_code(401);
    echo json_encode(['status' => false, 'message' => 'Username atau kata sandi salah']);
}
?>