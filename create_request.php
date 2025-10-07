<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$driver_id = $data['driver_id'] ?? '';
$mechanic_id = $data['mechanic_id'] ?? '';
$car_problem = $data['car_problem'] ?? '';

if (!$driver_id || !$mechanic_id || !$car_problem) {
    echo json_encode(["status" => "error", "message" => "All fields required"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO requests (driver_id, mechanic_id, car_problem) VALUES (?,?,?)");
$stmt->bind_param("iis", $driver_id, $mechanic_id, $car_problem);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Request created"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to create request"]);
}
?>
