<?php
require_once 'config.php';

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit;
}

$stmt = $pdo->query("SELECT id, name, email, role, created_at, last_login FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();

echo json_encode(['success' => true, 'users' => $users]);
?>