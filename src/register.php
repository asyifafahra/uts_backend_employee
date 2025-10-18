<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'index.php'; // koneksi ke database

$response = [];

try {
    // Pastikan hanya menerima metode POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Metode tidak diizinkan");
    }

    // Ambil data JSON dari Flutter
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    // Validasi input
    if (empty($name) || empty($email) || empty($password)) {
        throw new Exception("Data tidak lengkap");
    }

    // Cek apakah email sudah digunakan
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        throw new Exception("Email sudah digunakan");
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->execute([$name, $email, $hashedPassword]);

    $response = [
        'isSuccess' => true,
        'message' => 'Registrasi berhasil'
    ];

} catch (Exception $e) {
    $response = [
        'isSuccess' => false,
        'message' => 'Error: ' . $e->getMessage()
    ];
}

echo json_encode($response);
?>
