<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo 'unauthorized';
    exit;
}

$user_id = $_SESSION['user_id'];
$dish_id = $_POST['dish_id'] ?? null;

if (!$dish_id) {
    echo 'no_dish';
    exit;
}

$stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND dish_id = ?");
$stmt->bind_param("ii", $user_id, $dish_id);
$stmt->execute();

echo 'removed';
?>
