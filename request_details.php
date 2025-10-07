<?php
header("Content-Type: application/json");
require "db.php";

$request_id = $_GET['request_id'] ?? '';

if (!$request_id) {
    echo json_encode(["status" => "error", "message" => "Request ID required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT r.*, d.name AS driver_name, d.phone AS driver_phone, 
           m.name AS mechanic_name, m.phone AS mechanic_phone
    FROM requests r
    JOIN users d ON r.driver_id = d.id
    JOIN users m ON r.mechanic_id = m.id
    WHERE r.id=?
");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(["status" => "success", "request" => $row]);
} else {
    echo json_encode(["status" => "error", "message" => "Request not found"]);
}
?>
