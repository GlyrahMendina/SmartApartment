<?php
header('Content-Type: application/json; charset=utf-8');
include 'smartapartment.php';

$title = $_POST['title'] ?? '';
$category = $_POST['category'] ?? 'general';
$message = $_POST['message'] ?? '';
$author = $_POST['author'] ?? 'Management';
$date = date('Y-m-d');

if (trim($title) === '' || trim($message) === '') {
    echo json_encode(["success" => false, "error" => "Missing required fields"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO announcements (title, category, message, date, author) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $title, $category, $message, $date, $author);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}
$stmt->close();
$conn->close();
?>
 