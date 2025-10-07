<?php
header("Content-Type: application/json");
require "db.php";

$driverLat = $_GET['lat'] ?? '';
$driverLng = $_GET['lng'] ?? '';
$specialization = $_GET['specialization'] ?? '';

if (!$driverLat || !$driverLng) {
    echo json_encode(["status" => "error", "message" => "Driver location required"]);
    exit;
}

$sql = "SELECT id, name, phone, specialization, latitude, longitude,
        (6371 * acos(cos(radians(?)) * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(?)) 
        + sin(radians(?)) * sin(radians(latitude)))) AS distance
        FROM users WHERE role='mechanic' AND is_available=1";

if ($specialization && $specialization != "All") {
    $sql .= " AND specialization=?";
}

$sql .= " HAVING distance < 50 ORDER BY distance ASC";

if ($specialization && $specialization != "All") {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ddds", $driverLat, $driverLng, $driverLat, $specialization);
} else {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ddd", $driverLat, $driverLng, $driverLat);
}

$stmt->execute();
$result = $stmt->get_result();

$mechanics = [];
while ($row = $result->fetch_assoc()) {
    $mechanics[] = $row;
}

echo json_encode(["status" => "success", "mechanics" => $mechanics]);
?>
