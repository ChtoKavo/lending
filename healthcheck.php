<?php
// Скрипт для проверки ошибок приложения
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=utf-8');

$checks = [];

// 1. Проверка конфигурации
$checks['config'] = [
    'name' => 'Конфигурация БД',
    'status' => 'checking'
];

try {
    include 'config.php';
    $checks['config']['status'] = 'ok';
    $checks['config']['details'] = 'Конфиг успешно загружен';
} catch (Exception $e) {
    $checks['config']['status'] = 'error';
    $checks['config']['error'] = $e->getMessage();
}

// 2. Проверка подключения к БД
$checks['database'] = [
    'name' => 'Подключение к БД',
    'status' => 'checking'
];

try {
    $result = getResults("SELECT COUNT(*) as count FROM users");
    if (isset($result['error'])) {
        throw new Exception($result['error']);
    }
    $checks['database']['status'] = 'ok';
    $checks['database']['users_count'] = $result[0]['count'];
    $checks['database']['details'] = 'Таблица users доступна';
} catch (Exception $e) {
    $checks['database']['status'] = 'error';
    $checks['database']['error'] = $e->getMessage();
}

// 3. Проверка таблиц
$checks['tables'] = [
    'name' => 'Таблицы БД',
    'status' => 'checking',
    'tables' => []
];

$tables = ['users', 'messages', 'posts', 'comments', 'logs'];
foreach ($tables as $table) {
    try {
        $result = $conn->query("SELECT COUNT(*) FROM $table");
        if ($result) {
            $row = $result->fetch_row();
            $checks['tables']['tables'][$table] = [
                'status' => 'ok',
                'rows' => $row[0]
            ];
        }
    } catch (Exception $e) {
        $checks['tables']['tables'][$table] = [
            'status' => 'error',
            'error' => $e->getMessage()
        ];
    }
}

// 4. Проверка сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';

$checks['session'] = [
    'name' => 'Сессия',
    'status' => 'ok',
    'session_id' => session_id(),
    'is_logged_in' => isUserLoggedIn(),
    'user_data' => $_SESSION
];

// 5. Проверка функций auth
$checks['auth_functions'] = [
    'name' => 'Функции авторизации',
    'functions' => [
        'isUserLoggedIn' => function_exists('isUserLoggedIn') ? 'ok' : 'error',
        'getCurrentUser' => function_exists('getCurrentUser') ? 'ok' : 'error',
        'loginUser' => function_exists('loginUser') ? 'ok' : 'error',
        'logoutUser' => function_exists('logoutUser') ? 'ok' : 'error',
        'isAdmin' => function_exists('isAdmin') ? 'ok' : 'error'
    ]
];

// 6. Проверка файлов
$checks['files'] = [
    'name' => 'Критичные файлы',
    'files' => []
];

$critical_files = [
    'config.php',
    'auth.php',
    'profile.php',
    'login.php',
    'logout_api.php',
    'login_api.php',
    'register_api.php'
];

foreach ($critical_files as $file) {
    $path = dirname(__FILE__) . '/' . $file;
    $checks['files']['files'][$file] = [
        'exists' => file_exists($path) ? 'yes' : 'no',
        'readable' => is_readable($path) ? 'yes' : 'no',
        'size' => file_exists($path) ? filesize($path) : 0
    ];
}

// 7. Проверка PHP версии
$checks['environment'] = [
    'name' => 'Окружение',
    'php_version' => phpversion(),
    'php_sapi' => php_sapi_name(),
    'session_save_path' => session_save_path(),
    'session_status' => session_status(),
    'max_upload_size' => ini_get('upload_max_filesize'),
    'memory_limit' => ini_get('memory_limit')
];

// Общий статус
$all_ok = true;
foreach ($checks as $check) {
    if (isset($check['status']) && $check['status'] === 'error') {
        $all_ok = false;
        break;
    }
}

$output = [
    'overall_status' => $all_ok ? 'ok' : 'error',
    'timestamp' => date('Y-m-d H:i:s'),
    'checks' => $checks
];

if (!$all_ok) {
    http_response_code(500);
}

echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
