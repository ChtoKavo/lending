<?php
// Начинаем сессию
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';

header('Content-Type: application/json; charset=utf-8');
// Запретить кеширование
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

try {
    $result = logoutUser();
    
    // Удаляем все cookies
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, 
            $params["path"], $params["domain"], 
            $params["secure"], $params["httponly"]
        );
    }
    setcookie('user_id', '', time() - 3600, '/');
    setcookie('PHPSESSID', '', time() - 3600, '/');
    
    http_response_code(200);
} catch (Exception $e) {
    $result = [
        'success' => false,
        'message' => 'Ошибка при выходе: ' . $e->getMessage()
    ];
    http_response_code(500);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
?>
