<?php
header('Content-Type: application/json; charset=utf-8');
include 'smartapartment.php';

$sql = "SELECT id, title, category, message, date, author FROM announcements ORDER BY date DESC, id DESC";
$result = $conn->query($sql);

$rows = [];
while ($r = $result->fetch_assoc()) $rows[] = $r;

echo json_encode(["success" => true, "data" => $rows]);
$conn->close();
?>
