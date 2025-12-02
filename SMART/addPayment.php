<?php
header('Content-Type: application/json; charset=utf-8');
include 'smartapartment.php';

$date = date('Y-m-d');
$type = $_POST['type'] ?? '';
$amount = $_POST['amount'] ?? 0;
$method = $_POST['method'] ?? '';
$notes = $_POST['notes'] ?? '';

if (trim($type) === '' || floatval($amount) <= 0) {
    echo json_encode(["success" => false, "error" => "Missing or invalid fields"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO payments (`date`, `type`, `amount`, `status`, `method`, `notes`) VALUES (?, ?, ?, 'completed', ?, ?)");
$stmt->bind_param("ssiss", $date, $type, $amount, $method, $notes);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}
$stmt->close();
$conn->close();
?>
