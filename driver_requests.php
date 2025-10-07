<?php
header("Content-Type: application/json");
require "db.php";

$driver_id = $_GET['driver_id'] ?? '';

if (!$driver_id) {
    echo json_encode(["status" => "error", "message" => "Driver ID required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT r.id, r.car_problem, r.status, r.created_at,
           u.name AS mechanic_name, u.phone AS mechanic_phone, u.specialization
    FROM requests r
    JOIN users u ON r.mechanic_id = u.id
    WHERE r.driver_id=? ORDER BY r.created_at DESC
");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode(["status" => "success", "requests" => $requests]);
?>
