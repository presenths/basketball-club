<?php
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$name = $data['name'] ?? '';
$position = $data['position'] ?? '';
$number = $data['number'] ?? 0;
$stats = $data['stats'] ?? '';

if (empty($name) || empty($position) || empty($number)) {
    echo json_encode(['success' => false, 'message' => 'Заполните имя, амплуа и номер']);
    exit;
}

// Сохраняем игрока в базу данных
$stmt = $pdo->prepare("INSERT INTO players (name, position, number, stats) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $position, $number, $stats]);

// Логируем действие
logAction($pdo, $_SESSION['user_id'], $_SESSION['user_name'], 'add_player', "Добавил игрока: $name ($position, №$number)");

echo json_encode(['success' => true, 'message' => 'Игрок добавлен в базу']);
?>