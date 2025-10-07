<?php
header("Content-Type: application/json");
require "db.php";

$mechanic_id = $_GET['mechanic_id'] ?? '';

if (!$mechanic_id) {
    echo json_encode(["status" => "error", "message" => "Mechanic ID required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT r.id, r.car_problem, r.status, u.name AS driver_name, u.phone AS driver_phone
    FROM requests r
    JOIN users u ON r.driver_id = u.id
    WHERE r.mechanic_id=? ORDER BY r.created_at DESC
");
$stmt->bind_param("i", $mechanic_id);
$stmt->execute();
$result = $stmt->get_result();

$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode(["status" => "success", "requests" => $requests]);
?>
