<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$request_id = $data['request_id'] ?? '';
$status = $data['status'] ?? '';

if (!$request_id || !in_array($status, ['accepted','rejected'])) {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit;
}

$stmt = $conn->prepare("UPDATE requests SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $request_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Request updated"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update"]);
}
?>
