<?php
error_reporting(0);
ini_set('display_errors', 0);

// Конфигурация подключения к БД
define('DB_HOST', '151.241.228.247');
define('DB_USER', 'admin');
define('DB_PASS', 'root');
define('DB_NAME', 'app_db');
define('DB_PORT', 3306);

echo "Попытка подключения к БД...\n";
echo "Хост: " . DB_HOST . "\n";
echo "Пользователь: " . DB_USER . "\n";
echo "База: " . DB_NAME . "\n";
echo "Порт: " . DB_PORT . "\n\n";

// Создаём подключение к БД
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if ($conn->connect_error) {
    echo "ОШИБКА подключения: " . $conn->connect_error . "\n";
    exit(1);
}

echo "✓ Подключение успешно!\n";

// Проверяем таблицы
$result = $conn->query("SHOW TABLES");
echo "\nТаблицы в БД:\n";
if ($result) {
    while ($row = $result->fetch_row()) {
        echo "  - " . $row[0] . "\n";
    }
} else {
    echo "  Таблицы не найдены\n";
}

$conn->close();
echo "\n✓ Проверка завершена\n";
?>
