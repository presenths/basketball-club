<?php
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$userId = $data['user_id'] ?? 0;

// Не даем удалить самого себя
if ($userId == $_SESSION['user_id']) {
    echo json_encode(['success' => false, 'message' => 'Нельзя удалить самого себя']);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$userId]);

logAction($pdo, $_SESSION['user_id'], $_SESSION['user_name'], 'delete_user', "Удалил пользователя ID:$userId");

echo json_encode(['success' => true]);
?>