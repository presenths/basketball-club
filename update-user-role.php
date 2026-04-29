<?php
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$userId = $data['user_id'] ?? 0;
$newRole = $data['role'] ?? 'user';

$stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
$stmt->execute([$newRole, $userId]);

logAction($pdo, $_SESSION['user_id'], $_SESSION['user_name'], 'change_role', "Изменил роль пользователя ID:$userId на $newRole");

echo json_encode(['success' => true]);
?>