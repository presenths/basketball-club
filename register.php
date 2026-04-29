<?php
// register.php
require_once 'config.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Ошибка: данные не получены']);
    exit;
}

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (strlen($name) < 2) {
    echo json_encode(['success' => false, 'message' => 'Имя слишком короткое']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Неверный email']);
    exit;
}
if (strlen($password) < 4) {
    echo json_encode(['success' => false, 'message' => 'Пароль должен быть минимум 4 символа']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Email уже зарегистрирован']);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");

if ($stmt->execute([$name, $email, $hashedPassword])) {
    $_SESSION['user_id'] = $pdo->lastInsertId();
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    
    echo json_encode([
        'success' => true,
        'message' => 'Регистрация успешна!',
        'user' => ['name' => $name, 'email' => $email]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка при регистрации']);
}
?>