<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? '';

    if (empty($id)) {
        throw new Exception("ID tidak boleh kosong");
    }

    $check = $pdo->prepare("SELECT id FROM employees WHERE id = ?");
    $check->execute([$id]);
    if ($check->rowCount() === 0) {
        throw new Exception("Data dengan ID tersebut tidak ditemukan");
    }

    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode([
        "isSuccess" => true,
        "message" => "Data pegawai berhasil dihapus"
    ]);
} catch (Exception $e) {
    echo json_encode([
        "isSuccess" => false,
        "message" => $e->getMessage()
    ]);
}
?>
