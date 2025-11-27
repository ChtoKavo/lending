<?php
// API для работы с сообщениями
include 'config.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
    case 'create':
        // Создать новое сообщение
        if ($method !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        
        if (empty($data['name']) || empty($data['email']) || empty($data['subject']) || empty($data['message'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Не заполнены обязательные поля'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $result = insert(
            "INSERT INTO messages (name, email, subject, message, status) VALUES (?, ?, ?, ?, 'new')",
            [
                $data['name'],
                $data['email'],
                $data['subject'],
                $data['message']
            ]
        );
        
        if (isset($result['error'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $result['error']], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Сообщение отправлено'], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    case 'get_all':
        // Получить все сообщения
        $status = $_GET['status'] ?? '';
        
        if ($status) {
            $messages = getResults("SELECT * FROM messages WHERE status = ? ORDER BY created_at DESC", [$status]);
        } else {
            $messages = getResults("SELECT * FROM messages ORDER BY created_at DESC");
        }
        
        echo json_encode(['status' => 'success', 'data' => $messages], JSON_UNESCAPED_UNICODE);
        break;
    
    case 'get':
        // Получить одно сообщение
        $id = $_GET['id'] ?? 0;
        $message = getOne("SELECT * FROM messages WHERE id = ?", [$id]);
        
        if ($message) {
            echo json_encode(['status' => 'success', 'data' => $message], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Сообщение не найдено'], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    case 'update_status':
        // Обновить статус
        if ($method !== 'PUT' && $method !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $id = $_GET['id'] ?? 0;
        $data = json_decode(file_get_contents('php://input'), true);
        $new_status = $data['status'] ?? '';
        
        if (!in_array($new_status, ['new', 'read', 'archived'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Неверный статус'], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $result = update("UPDATE messages SET status = ? WHERE id = ?", [$new_status, $id]);
        
        if (isset($result['error'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $result['error']], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Статус обновлён'], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    case 'delete':
        // Удалить сообщение
        $id = $_GET['id'] ?? 0;
        $result = update("DELETE FROM messages WHERE id = ?", [$id]);
        
        if (isset($result['error'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => $result['error']], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Сообщение удалено'], JSON_UNESCAPED_UNICODE);
        }
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Неизвестное действие'], JSON_UNESCAPED_UNICODE);
        break;
}
?>
