<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

// Проверка авторизации (с поддержкой обоих вариантов сессии)
if (!isset($_SESSION['user_id']) && !isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit;
}

// Получаем user_id из сессии (поддерживаем оба варианта)
$user_id = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null;

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit;
}

$dish_id = $_POST['dish_id'] ?? null;

if (!$dish_id) {
    echo json_encode(['success' => false, 'message' => 'Нет ID блюда']);
    exit;
}

// Проверяем, не добавлено ли уже это блюдо в избранное
$check_stmt = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND dish_id = ?");
$check_stmt->bind_param("ii", $user_id, $dish_id);
$check_stmt->execute();

if ($check_stmt->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Блюдо уже в избранном']);
    exit;
}

// Проверка наличия блюда в базе
$stmt = $conn->prepare("SELECT id FROM recipes WHERE id = ?");
$stmt->bind_param("i", $dish_id);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    // Добавление в избранное
    try {
        $insert_stmt = $conn->prepare("INSERT INTO favorites (user_id, dish_id) VALUES (?, ?)");
        $insert_stmt->bind_param("ii", $user_id, $dish_id);
        $insert_stmt->execute();
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: '.$e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Блюдо не найдено в базе']);
}

// Закрываем соединения
if (isset($check_stmt)) $check_stmt->close();
if (isset($stmt)) $stmt->close();
if (isset($insert_stmt)) $insert_stmt->close();
$conn->close();
?>