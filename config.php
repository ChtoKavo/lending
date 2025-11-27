<?php
// Guard - не подключаем дважды
if (defined('DB_CONFIG_LOADED')) {
    return;
}
define('DB_CONFIG_LOADED', true);

// Отключаем вывод ошибок только для веб-запросов
if (php_sapi_name() !== 'cli') {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Конфигурация подключения к БД
define('DB_HOST', '151.241.228.247');
define('DB_USER', 'admin');
define('DB_PASS', 'root');
define('DB_NAME', 'app_db');
define('DB_PORT', 3306);

// Создаём подключение к БД
$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Проверяем подключение
if ($conn->connect_error) {
    if (php_sapi_name() === 'cli') {
        die('Ошибка подключения к БД: ' . $conn->connect_error);
    }
    
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(503);
    exit(json_encode([
        'success' => false,
        'message' => 'Ошибка подключения к БД. Сервер недоступен.'
    ], JSON_UNESCAPED_UNICODE));
}

// Устанавливаем кодировку UTF-8
$conn->set_charset("utf8mb4");

// Функция для безопасного выполнения запросов
if (!function_exists('executeQuery')) {
    function executeQuery($query, $params = []) {
        global $conn;
        
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            return ['error' => 'Ошибка подготовки запроса: ' . $conn->error];
        }
        
        if (!empty($params)) {
            $types = '';
            $values = [];
            
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
                $values[] = $param;
            }
            
            $stmt->bind_param($types, ...$values);
        }
        
        if (!$stmt->execute()) {
            return ['error' => 'Ошибка выполнения запроса: ' . $stmt->error];
        }
        
        return $stmt;
    }
}

// Функция для получения всех результатов
if (!function_exists('getResults')) {
    function getResults($query, $params = []) {
        $stmt = executeQuery($query, $params);
        
        if (is_array($stmt) && isset($stmt['error'])) {
            return $stmt;
        }
        
        $result = $stmt->get_result();
        $data = [];
        
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        
        $stmt->close();
        return $data;
    }
}

// Функция для получения одного результата
if (!function_exists('getOne')) {
    function getOne($query, $params = []) {
        $result = getResults($query, $params);
        
        if (isset($result['error'])) {
            return $result;
        }
        
        return count($result) > 0 ? $result[0] : null;
    }
}

// Функция для вставки данных
if (!function_exists('insert')) {
    function insert($query, $params = []) {
        global $conn;
        $stmt = executeQuery($query, $params);
        
        if (is_array($stmt) && isset($stmt['error'])) {
            return $stmt;
        }
        
        $id = $conn->insert_id;
        $stmt->close();
        
        return ['id' => $id, 'success' => true];
    }
}

// Функция для обновления/удаления
if (!function_exists('update')) {
    function update($query, $params = []) {
        global $conn;
        $stmt = executeQuery($query, $params);
        
        if (is_array($stmt) && isset($stmt['error'])) {
            return $stmt;
        }
        
        $affected = $conn->affected_rows;
        $stmt->close();
        
        return ['affected_rows' => $affected, 'success' => true];
    }
}
?>
