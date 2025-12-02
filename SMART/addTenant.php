<?php
header('Content-Type: application/json; charset=utf-8');
include 'smartapartment.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$unit = $_POST['unit'] ?? '';
$rent = $_POST['rent'] ?? 0;

if (trim($name) === '' || trim($unit) === '') {
    echo json_encode(["success" => false, "error" => "Missing required fields"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO tenants (name, email, unit, rent, status) VALUES (?, ?, ?, ?, 'active')");
$stmt->bind_param("sssd", $name, $email, $unit, $rent);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}
$stmt->close();
$conn->close();
?>
