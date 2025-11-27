<?php
// API для входа
// Начинаем сессию ПЕРЕД любым выводом
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';

header('Content-Type: application/json; charset=utf-8');
// Запретить кеширование
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Неверные данные'], JSON_UNESCAPED_UNICODE);
    exit;
}

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$remember = $data['remember'] ?? false;

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Не заполнены обязательные поля'], JSON_UNESCAPED_UNICODE);
    exit;
}

$result = loginUser($email, $password);

if ($result['success']) {
    if ($remember) {
        // Опционально: сохраняем информацию в cookie на 30 дней
        setcookie('user_id', $_SESSION['user_id'], time() + (30 * 24 * 60 * 60), '/', '', false, true);
    }
    
    http_response_code(200);
} else {
    http_response_code(401);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>
