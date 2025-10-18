<?php
require_once "index.php";

// 🔹 Tambahkan CORS headers lengkap
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// 🔹 Handle preflight request (OPTIONS) agar browser tidak error
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 🔹 Ambil data JSON dari body request
$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->id) &&
    !empty($data->name) &&
    !empty($data->position) &&
    !empty($data->phone) &&
    !empty($data->email) &&
    !empty($data->address)
) {
    $query = "UPDATE employees SET 
                name = :name,
                position = :position,
                phone = :phone,
                email = :email,
                address = :address,
                updated_at = NOW()
              WHERE id = :id";

    $stmt = $pdo->prepare($query);
    $result = $stmt->execute([
        ":id" => $data->id,
        ":name" => $data->name,
        ":position" => $data->position,
        ":phone" => $data->phone,
        ":email" => $data->email,
        ":address" => $data->address
    ]);

    if ($result) {
        echo json_encode(["isSuccess" => true, "message" => "Pegawai berhasil diperbarui"]);
    } else {
        echo json_encode(["isSuccess" => false, "message" => "Gagal memperbarui pegawai"]);
    }
} else {
    echo json_encode(["isSuccess" => false, "message" => "Data tidak lengkap"]);
}
?>
