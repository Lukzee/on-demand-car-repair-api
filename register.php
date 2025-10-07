<?php
header("Content-Type: application/json");
require "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$phone = $data['phone'] ?? '';
$password = $data['password'] ?? '';
$role = $data['role'] ?? 'driver';
$specialization = $data['specialization'] ?? null;
$latitude = $data['latitude'] ?? null;
$longitude = $data['longitude'] ?? null;

if (!$name || !$email || !$phone || !$password) {
    echo json_encode(["status" => "error", "message" => "All fields required"]);
    exit;
}

$hashed = password_hash($password, PASSWORD_BCRYPT);

// check duplicate
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already exists"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (name,email,phone,password,role,specialization,latitude,longitude) VALUES (?,?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssdd", $name, $email, $phone, $hashed, $role, $specialization, $latitude, $longitude);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Registration successful"]);
} else {
    echo json_encode(["status" => "error", "message" => "Registration failed"]);
}
?>
