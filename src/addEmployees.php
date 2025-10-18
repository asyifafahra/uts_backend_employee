<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $data = json_decode(file_get_contents("php://input"), true);

    $name = $data['name'] ?? '';
    $position = $data['position'] ?? '';
    $phone = $data['phone'] ?? '';
    $email = $data['email'] ?? '';
    $address = $data['address'] ?? '';

    if (!$name || !$position || !$phone || !$email) {
        throw new Exception("Semua field wajib diisi!");
    }

    $stmt = $pdo->prepare("INSERT INTO employees (name, position, phone, email, address, created_at, updated_at)
                           VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->execute([$name, $position, $phone, $email, $address]);

    echo json_encode([
        "isSuccess" => true,
        "message" => "Pegawai berhasil ditambahkan"
    ]);
} catch (Exception $e) {
    echo json_encode([
        "isSuccess" => false,
        "message" => $e->getMessage()
    ]);
}
?>
