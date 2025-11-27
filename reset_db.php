<?php
// Скрипт для полной очистки и инициализации тестовых пользователей
include 'config.php';

header('Content-Type: application/json; charset=utf-8');

$result = [];

try {
    // 1. Очищаем таблицу users
    if ($conn->query("TRUNCATE TABLE users") === TRUE) {
        $result[] = ['action' => 'truncate_users', 'status' => 'success'];
    } else {
        throw new Exception('Ошибка при очистке таблицы users: ' . $conn->error);
    }

    // 2. Очищаем таблицу logs
    if ($conn->query("TRUNCATE TABLE logs") === TRUE) {
        $result[] = ['action' => 'truncate_logs', 'status' => 'success'];
    } else {
        throw new Exception('Ошибка при очистке таблицы logs: ' . $conn->error);
    }

    // 3. Добавляем тестовых пользователей
    $admin_insert = insert(
        "INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)",
        ['Администратор', 'admin@example.com', password_hash('admin123', PASSWORD_BCRYPT), '+7 (999) 999-99-99', 'admin']
    );
    
    if (isset($admin_insert['error'])) {
        throw new Exception('Ошибка при добавлении администратора: ' . $admin_insert['error']);
    }
    $result[] = ['action' => 'add_admin', 'status' => 'success', 'user_id' => $admin_insert['id']];

    // 4. Добавляем обычного пользователя
    $user_insert = insert(
        "INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)",
        ['Тестовый пользователь', 'user@example.com', password_hash('user123', PASSWORD_BCRYPT), '+7 (888) 888-88-88', 'user']
    );
    
    if (isset($user_insert['error'])) {
        throw new Exception('Ошибка при добавлении пользователя: ' . $user_insert['error']);
    }
    $result[] = ['action' => 'add_user', 'status' => 'success', 'user_id' => $user_insert['id']];

    // 5. Получаем всех пользователей
    $users = getResults("SELECT id, name, email, role FROM users ORDER BY id");
    if (isset($users['error'])) {
        throw new Exception('Ошибка при получении пользователей: ' . $users['error']);
    }

    // Финальный результат
    $final_result = [
        'status' => 'success',
        'message' => 'База данных успешно очищена и инициализирована',
        'operations' => $result,
        'users' => $users,
        'test_accounts' => [
            ['email' => 'admin@example.com', 'password' => 'admin123', 'role' => 'admin'],
            ['email' => 'user@example.com', 'password' => 'user123', 'role' => 'user']
        ]
    ];

    echo json_encode($final_result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'operations' => $result
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>
