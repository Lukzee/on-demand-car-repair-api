<?php
header("Content-Type: application/json");
require "db.php";

$id = $_GET['id'] ?? '';

if (!$id) {
    echo json_encode(["status" => "error", "message" => "User ID required"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, phone, role, specialization, latitude, longitude FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "success", "data" => $result->fetch_assoc()]);
} else {
    echo json_encode(["status" => "error", "message" => "User not found"]);
}
?>
