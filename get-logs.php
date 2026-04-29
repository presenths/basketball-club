<?php
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$stmt = $pdo->query("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 100");
$logs = $stmt->fetchAll();

echo json_encode(['success' => true, 'logs' => $logs]);
?>