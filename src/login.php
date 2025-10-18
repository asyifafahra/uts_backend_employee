<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'index.php'; // koneksi database

$response = [];

// Handle preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Metode tidak diizinkan");
    }

    // Bisa ambil dari JSON atau form-data
    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input) $input = $_POST;

    $email = trim($input['email'] ?? '');
    $password = trim($input['password'] ?? '');

    if (empty($email) || empty($password)) {
        throw new Exception("Email dan password wajib diisi");
    }

    // Cek user berdasarkan email
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifikasi password hash
    if ($user && password_verify($password, $user['password'])) {
        $response = [
            'isSuccess' => true,
            'message' => 'Login berhasil',
            'data' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ]
        ];
    } else {
        $response = [
            'isSuccess' => false,
            'message' => 'Email atau password salah'
        ];
    }

} catch (Exception $e) {
    $response = [
        'isSuccess' => false,
        'message' => 'Error: ' . $e->getMessage()
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
