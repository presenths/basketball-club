<?php
// update-match.php - Обновление матча
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'] ?? 0;
$date = $data['date'] ?? '';
$opponent = $data['opponent'] ?? '';
$location = $data['location'] ?? '';
$venue = $data['venue'] ?? '';
$score = $data['score'] ?? '';
$is_home = $data['is_home'] ?? 1;

$stmt = $pdo->prepare("UPDATE schedule SET date = ?, opponent = ?, location = ?, venue = ?, score = ?, is_home = ? WHERE id = ?");
$stmt->execute([$date, $opponent, $location, $venue, $score, $is_home, $id]);

logAction($pdo, $_SESSION['user_id'], $_SESSION['user_name'], 'update_match', "Обновил матч ID:$id");

echo json_encode(['success' => true, 'message' => 'Матч обновлен']);
?>