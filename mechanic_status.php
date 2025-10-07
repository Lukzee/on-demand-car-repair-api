<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$mechanic_id = $data['mechanic_id'] ?? '';
$is_available = $data['is_available'] ?? '';

if (!$mechanic_id || $is_available === '') {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET is_available=? WHERE id=?");
$stmt->bind_param("ii", $is_available, $mechanic_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Status updated"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed"]);
}
?>
