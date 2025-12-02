<?php
header('Content-Type: application/json; charset=utf-8');
include 'smartapartment.php';

$id = intval($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!$id || trim($status) === '') {
    echo json_encode(["success" => false, "error" => "Missing id or status"]);
    exit;
}

$stmt = $conn->prepare("UPDATE maintenance_requests SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) echo json_encode(["success" => true]);
else echo json_encode(["success" => false, "error" => $stmt->error]);

$stmt->close();
$conn->close();
?>
