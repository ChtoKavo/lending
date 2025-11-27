<?php
// API для работы с пользователями
include 'config.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
    case 'get_all':
        // Получить всех пользователей
        $users = getResults("SELECT id, name, email, phone, created_at FROM users ORDER BY created_at DESC");
        echo json_encode(['status' => 'success', 'data' => $users], JSON_UNESCAPED_UNICODE);
        break;
    
    case 'get':
        // Получить одного пользователя
        $id = $_GET['id'] ?? 0;
        $user = getOne("SELECT id, name, email, phone, created_at FROM users WHERE id = ?", [$id]);
        
        if ($user) {
            echo json_encode(['status' => 'success', 'data' => $user], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Пользователь не найден'], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    case 'create':
        // Создать пользователя
        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Не заполнены обязательные поля'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $result = insert(
            "INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)",
            [
                $data['name'],
                $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['phone'] ?? null
            ]
        );
        
        if (isset($result['error'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $result['error']], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Пользователь создан', 'id' => $result['id']], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    case 'update':
        // Обновить пользователя
        if ($method !== 'PUT' && $method !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $id = $_GET['id'] ?? 0;
        $data = json_decode(file_get_contents('php://input'), true);
        
        $result = update(
            "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?",
            [
                $data['name'] ?? '',
                $data['email'] ?? '',
                $data['phone'] ?? null,
                $id
            ]
        );
        
        if (isset($result['error'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $result['error']], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Пользователь обновлён'], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    case 'delete':
        // Удалить пользователя
        if ($method !== 'DELETE' && $method !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $id = $_GET['id'] ?? 0;
        $result = update("DELETE FROM users WHERE id = ?", [$id]);
        
        if (isset($result['error'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $result['error']], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Пользователь удалён'], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Неизвестное действие'], JSON_UNESCAPED_UNICODE);
        break;
}
?>
