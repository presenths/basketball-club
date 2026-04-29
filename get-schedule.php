<?php
// get-schedule.php - Получение расписания
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM schedule ORDER BY 
    CASE 
        WHEN date LIKE '%апреля%' THEN 1
        WHEN date LIKE '%мая%' THEN 2
        ELSE 3
    END, id");
$schedule = $stmt->fetchAll();

echo json_encode(['success' => true, 'schedule' => $schedule]);
?>