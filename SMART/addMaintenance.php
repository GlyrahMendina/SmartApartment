<?php
header('Content-Type: application/json; charset=utf-8');
include 'smartapartment.php';

$tenant = $_POST['tenant'] ?? '';
$unit = $_POST['unit'] ?? '';
$type = $_POST['type'] ?? '';
$priority = $_POST['priority'] ?? 'low';
$description = $_POST['description'] ?? '';
$date = date('Y-m-d');

if (trim($tenant) === '' || trim($type) === '' || trim($description) === '') {
    echo json_encode(["success" => false, "error" => "Missing required fields"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO maintenance_requests (tenant, unit, type, priority, description, status, date) VALUES (?, ?, ?, ?, ?, 'pending', ?)");
$stmt->bind_param("ssssss", $tenant, $unit, $type, $priority, $description, $date);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}
$stmt->close();
$conn->close();
?>
