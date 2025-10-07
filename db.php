<?php
$host = "localhost";  // your cpanel db host
$user = "test_user";
$pass = "&n9E6)EXk(Zq6kh@";
$dbname = "on_demand";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB Connection failed"]));
}
?>
