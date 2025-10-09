<?php
header("Content-Type: application/json");
require "db.php";

$request_id = $_GET['request_id'] ?? null;

if (!$request_id) {
    $data = json_decode(file_get_contents("php://input"), true);
    $request_id = $data['request_id'] ?? null;
}

if (!$request_id) {
    echo json_encode(["status" => "error", "message" => "Request ID required"]);
    exit;
}

$stmt = $conn->prepare("UPDATE requests SET status='cancelled' WHERE id=?");
$stmt->bind_param("i", $request_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Request cancelled"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Cannot cancel this request (already processed)"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Failed to cancel request"]);
}
?>
