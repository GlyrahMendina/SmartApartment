<?php
// smartapartment.php - DB connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "smartapartment"; // as in your dump

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "DB connection failed: " . $conn->connect_error]);
    exit;
}
$conn->set_charset("utf8mb4");
?>
