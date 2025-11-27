<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// API для регистрации - ТЕСТИРОВАНИЕ
include 'config.php';
include 'auth.php';

// Логируем запрос
$input = file_get_contents('php://input');
file_put_contents('/tmp/register_debug.txt', 'Input: ' . $input . "\n", FILE_APPEND);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($input, true);

file_put_contents('/tmp/register_debug.txt', 'Data: ' . json_encode($data) . "\n", FILE_APPEND);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Неверные данные'], JSON_UNESCAPED_UNICODE);
    exit;
}

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$phone = $data['phone'] ?? '';

if (empty($name) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Не заполнены обязательные поля'], JSON_UNESCAPED_UNICODE);
    exit;
}

$result = registerUser($name, $email, $password, $phone ?: null);

file_put_contents('/tmp/register_debug.txt', 'Result: ' . json_encode($result) . "\n", FILE_APPEND);

if ($result['success']) {
    http_response_code(201);
} else {
    http_response_code(400);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>
