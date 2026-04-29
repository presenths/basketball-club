<?php
// delete-match.php - Удаление матча
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM schedule WHERE id = ?");
$stmt->execute([$id]);

logAction($pdo, $_SESSION['user_id'], $_SESSION['user_name'], 'delete_match', "Удалил матч ID:$id");

echo json_encode(['success' => true, 'message' => 'Матч удален']);
?>