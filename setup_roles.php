<?php
// Скрипт для добавления колонки роли в существующую БД
include 'config.php';

$result = [];

// Проверяем, существует ли колонка role
$checkColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");

if ($checkColumn && $checkColumn->num_rows == 0) {
    // Колонка не существует, добавляем её
    $sql = "ALTER TABLE users ADD COLUMN role ENUM('user', 'admin', 'moderator') DEFAULT 'user' AFTER phone";
    
    if ($conn->query($sql) === TRUE) {
        $result['status'] = 'success';
        $result['message'] = 'Колонка role успешно добавлена в таблицу users';
        
        // Обновляем первого пользователя в админа
        $conn->query("UPDATE users SET role = 'admin' WHERE id = 1 LIMIT 1");
        $result['message'] .= '. Первый пользователь (id=1) установлен администратором.';
    } else {
        $result['status'] = 'error';
        $result['message'] = 'Ошибка при добавлении колонки: ' . $conn->error;
    }
} else {
    $result['status'] = 'info';
    $result['message'] = 'Колонка role уже существует в таблице users';
}

// Получаем текущих пользователей с их ролями
$users = getResults("SELECT id, name, email, role FROM users ORDER BY id");
$result['users'] = $users;

// Если это веб-запрос, выводим JSON
if (!empty($_GET['json'])) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} else {
    // CLI вывод
    echo "========================================\n";
    echo "Обновление системы ролей\n";
    echo "========================================\n\n";
    echo $result['status'] === 'success' ? "✓ " : "⚠ ";
    echo $result['message'] . "\n\n";
    
    if (!empty($result['users'])) {
        echo "Текущие пользователи:\n";
        foreach ($result['users'] as $user) {
            echo "- ID: {$user['id']}, Имя: {$user['name']}, Email: {$user['email']}, Роль: {$user['role']}\n";
        }
    }
    
    echo "\n========================================\n";
}
?>
