<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Неавторизован']);
    exit();
}

$userId = $_SESSION['user_id'];

$query = "SELECT r.id, r.title as name, r.image 
          FROM favorites f
          JOIN recipes r ON f.dish_id = r.id
          WHERE f.user_id = ?";
          
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$dishes = [];
while ($row = $result->fetch_assoc()) {
    $dishes[] = $row;
}

echo json_encode(['success' => true, 'dishes' => $dishes]);
?>