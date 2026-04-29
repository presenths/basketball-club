<?php
// get-players.php - Получение списка игроков
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM players ORDER BY number");
$players = $stmt->fetchAll();

echo json_encode(['success' => true, 'players' => $players]);
?>