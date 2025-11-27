<?php
// Скрипт для диагностики и очистки сессий
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';

$action = $_GET['action'] ?? '';
$result = [];

// Вывод в зависимости от типа запроса
$output_json = !empty($_GET['json']);
if (!$output_json) {
    header('Content-Type: text/html; charset=utf-8');
} else {
    header('Content-Type: application/json; charset=utf-8');
}

switch ($action) {
    case 'status':
        // Показать статус сессии
        $result = [
            'status' => 'ok',
            'session_id' => session_id(),
            'is_logged_in' => isUserLoggedIn(),
            'session_data' => $_SESSION,
            'user' => isUserLoggedIn() ? getCurrentUser() : null,
            'is_admin' => isAdmin(),
            'php_version' => phpversion(),
            'server_time' => date('Y-m-d H:i:s')
        ];
        break;

    case 'clear_session':
        // Полностью очистить сессию
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, 
                $params["path"], $params["domain"], 
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        $result = [
            'status' => 'success',
            'message' => 'Сессия полностью очищена и уничтожена',
            'redirect_to' => 'login.php'
        ];
        break;

    case 'clear_cookies':
        // Очистить все cookies
        if (isset($_SERVER['HTTP_COOKIE'])) {
            $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
            foreach ($cookies as $cookie) {
                $parts = explode('=', $cookie);
                $name = trim($parts[0]);
                setcookie($name, '', time() - 3600, '/');
            }
        }
        
        $result = [
            'status' => 'success',
            'message' => 'Все cookies очищены',
            'redirect_to' => 'login.php'
        ];
        break;

    case 'logout':
        // Выход пользователя
        logoutUser();
        $result = [
            'status' => 'success',
            'message' => 'Пользователь вышел из системы',
            'redirect_to' => 'login.php'
        ];
        break;

    case 'clean_all':
        // Полная очистка: сессия + cookies + storage
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, 
                $params["path"], $params["domain"], 
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        // Очистить все cookies
        if (isset($_SERVER['HTTP_COOKIE'])) {
            $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
            foreach ($cookies as $cookie) {
                $parts = explode('=', $cookie);
                $name = trim($parts[0]);
                setcookie($name, '', time() - 3600, '/');
            }
        }
        
        $result = [
            'status' => 'success',
            'message' => 'Полная очистка: сессия, cookies, localStorage очищены',
            'next_step' => 'Очистите localStorage в браузере или используйте reload'
        ];
        break;

    default:
        $result = [
            'status' => 'info',
            'message' => 'Доступные действия:',
            'actions' => [
                'status' => 'session_debug.php?action=status - Показать статус сессии',
                'clear_session' => 'session_debug.php?action=clear_session - Очистить сессию',
                'clear_cookies' => 'session_debug.php?action=clear_cookies - Очистить cookies',
                'logout' => 'session_debug.php?action=logout - Выход пользователя',
                'clean_all' => 'session_debug.php?action=clean_all - Полная очистка',
                'json' => 'Добавьте &json=1 для JSON ответа'
            ]
        ];
}

if ($output_json) {
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} else {
    // HTML вывод
    ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Диагностика сессий</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="debug-container">
        <h1>🔍 Диагностика сессий</h1>
        
        <?php if ($result['status'] === 'ok' || $result['status'] === 'success' || $result['status'] === 'info'): ?>
            <div class="debug-section">
                <h3 class="status-<?php echo $result['status']; ?>">
                    <?php echo ucfirst($result['status']); ?>: <?php echo $result['message']; ?>
                </h3>
                
                <?php if (!empty($result['is_logged_in'])): ?>
                    <p><strong class="status-ok">✓ Пользователь авторизован</strong></p>
                    <pre><?php print_r($result['user'], true); ?></pre>
                    <p>Статус: <strong><?php echo $result['is_admin'] ? '👑 Администратор' : '👤 Пользователь'; ?></strong></p>
                <?php else: ?>
                    <p><strong class="status-error">✗ Пользователь НЕ авторизован</strong></p>
                <?php endif; ?>
                
                <?php if (!empty($result['session_data'])): ?>
                    <h4>Данные сессии:</h4>
                    <pre><?php print_r($result['session_data'], true); ?></pre>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="debug-section">
            <h3>Доступные действия:</h3>
            <div class="button-group">
                <a href="session_debug.php?action=status&json=1" class="btn btn-info">📊 Статус (JSON)</a>
                <a href="session_debug.php?action=status" class="btn btn-info">📊 Статус</a>
                <a href="session_debug.php?action=logout" class="btn btn-warning">🚪 Выход</a>
                <a href="session_debug.php?action=clear_session" class="btn btn-warning">🗑️ Очистить сессию</a>
                <a href="session_debug.php?action=clear_cookies" class="btn btn-warning">🍪 Очистить cookies</a>
                <a href="session_debug.php?action=clean_all" class="btn btn-danger">💥 Полная очистка</a>
            </div>
        </div>
        
        <div class="debug-section">
            <h3>Дополнительно:</h3>
            <div class="button-group">
                <a href="index.php" class="btn btn-success">🏠 На главную</a>
                <a href="login.php" class="btn btn-success">🔐 На вход</a>
                <a href="profile.php" class="btn btn-success">👤 На профиль</a>
            </div>
        </div>
        
        <div class="debug-section">
            <h3>Информация сервера:</h3>
            <p>
                <strong>Session ID:</strong> <?php echo session_id(); ?><br>
                <strong>PHP версия:</strong> <?php echo phpversion(); ?><br>
                <strong>Время сервера:</strong> <?php echo date('Y-m-d H:i:s'); ?><br>
                <strong>Ваш IP:</strong> <?php echo $_SERVER['REMOTE_ADDR']; ?>
            </p>
        </div>
    </div>
</body>
</html>
    <?php
}
?>
