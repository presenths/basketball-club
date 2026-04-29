<?php
// login.php
require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Ошибка: данные не получены']);
    exit;
}

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'] ?? 'user';
    
    $update = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $update->execute([$user['id']]);
    
    logAction($pdo, $user['id'], $user['name'], 'login', 'Пользователь вошел в систему');
    
    echo json_encode([
        'success' => true,
        'message' => 'Вход выполнен!',
        'user' => [
            'name' => $user['name'], 
            'email' => $user['email'],
            'role' => $user['role'] ?? 'user'
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный email или пароль']);
}
?>