<?php
header('Content-Type: application/json; charset=utf-8');
include 'smartapartment.php';

$sql = "SELECT id, name, email, unit, rent, status FROM tenants ORDER BY id DESC";
$result = $conn->query($sql);

$rows = [];
while ($r = $result->fetch_assoc()) $rows[] = $r;

echo json_encode(["success" => true, "data" => $rows]);
$conn->close();
?>
