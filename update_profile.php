<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? '';
$name = $data['name'] ?? '';
$phone = $data['phone'] ?? '';
$specialization = $data['specialization'] ?? null;
$latitude = $data['latitude'] ?? null;
$longitude = $data['longitude'] ?? null;

if (!$id) {
    echo json_encode(["status" => "error", "message" => "User ID missing"]);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET name=?, phone=?, specialization=?, latitude=?, longitude=? WHERE id=?");
$stmt->bind_param("sssddi", $name, $phone, $specialization, $latitude, $longitude, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Profile updated"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed"]);
}
?>
