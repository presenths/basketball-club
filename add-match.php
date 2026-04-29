<?php
// add-match.php - Добавление матча
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$date = $data['date'] ?? '';
$opponent = $data['opponent'] ?? '';
$location = $data['location'] ?? '';
$venue = $data['venue'] ?? '';
$score = $data['score'] ?? '';
$is_home = $data['is_home'] ?? 1;

if (empty($date) || empty($opponent)) {
    echo json_encode(['success' => false, 'message' => 'Заполните дату и соперника']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO schedule (date, opponent, location, venue, score, is_home) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$date, $opponent, $location, $venue, $score, $is_home]);

logAction($pdo, $_SESSION['user_id'], $_SESSION['user_name'], 'add_match', "Добавил матч: $date vs $opponent");

echo json_encode(['success' => true, 'message' => 'Матч добавлен']);
?>