<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? '';
$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$specialization = $data['specialization'] ?? null;

if (!$id || !$name || !$phone) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET name=?, phone=?, specialization=? WHERE id=?");
$stmt->bind_param("sssi", $name, $phone, $specialization, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update profile"]);
}
?>
