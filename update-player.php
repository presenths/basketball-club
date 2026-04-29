<?php
// update-player.php - Обновление информации об игроке
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'] ?? 0;
$name = $data['name'] ?? '';
$position = $data['position'] ?? '';
$number = $data['number'] ?? 0;
$stats = $data['stats'] ?? '';

if (empty($name) || empty($position) || empty($number)) {
    echo json_encode(['success' => false, 'message' => 'Заполните имя, амплуа и номер']);
    exit;
}

$stmt = $pdo->prepare("UPDATE players SET name = ?, position = ?, number = ?, stats = ? WHERE id = ?");
$stmt->execute([$name, $position, $number, $stats, $id]);

logAction($pdo, $_SESSION['user_id'], $_SESSION['user_name'], 'update_player', "Обновил игрока ID:$id: $name ($position, №$number)");

echo json_encode(['success' => true, 'message' => 'Информация об игроке обновлена']);
?>