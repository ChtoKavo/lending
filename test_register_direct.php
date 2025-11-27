<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Прямой тест функций
include 'config.php';
include 'auth.php';

echo "=== ТЕСТ РЕГИСТРАЦИИ ===\n\n";

// Генерируем случайный email
$email = 'test' . time() . '@example.com';
echo "Тестовый email: " . $email . "\n";

// Проверяем, что пользователь не существует
$check = getOne("SELECT id FROM users WHERE email = ?", [$email]);
if (is_array($check) && isset($check['error'])) {
    echo "✗ Ошибка БД: " . $check['error'] . "\n";
    exit(1);
}

if ($check) {
    echo "✗ Пользователь уже существует\n";
    exit(1);
}

echo "✓ Пользователь не существует\n\n";

// Пытаемся зарегистрировать
echo "Регистрируем пользователя...\n";
$result = registerUser('Test User', $email, 'test123456', '+7 (999) 999-99-99');

echo "Результат: " . json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

if ($result['success']) {
    echo "✓ Регистрация успешна!\n";
    echo "ID пользователя: " . $result['user_id'] . "\n";
    
    // Проверяем, что пользователь существует
    $check = getOne("SELECT id, name, email FROM users WHERE id = ?", [$result['user_id']]);
    echo "Проверка в БД: " . json_encode($check, JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "✗ Регистрация не удалась: " . $result['message'] . "\n";
}
?>
