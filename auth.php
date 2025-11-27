<?php
// Guard - не подключаем дважды
if (defined('AUTH_LOADED')) {
    return;
}
define('AUTH_LOADED', true);

// Начинаем сессию
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

// Функция для регистрации
function registerUser($name, $email, $password, $phone = null) {
    // Проверяем, есть ли уже такой email
    $existing = getOne("SELECT id FROM users WHERE email = ?", [$email]);
    
    if (is_array($existing) && isset($existing['error'])) {
        return ['success' => false, 'message' => 'Ошибка БД: ' . $existing['error']];
    }
    
    if ($existing) {
        return ['success' => false, 'message' => 'Пользователь с таким email уже существует'];
    }
    
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Пароль должен быть не менее 6 символов'];
    }
    
    $result = insert(
        "INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)",
        [
            $name,
            $email,
            password_hash($password, PASSWORD_BCRYPT),
            $phone,
            'user'  // Новые пользователи регистрируются как 'user'
        ]
    );
    
    if (isset($result['error'])) {
        return ['success' => false, 'message' => $result['error']];
    }
    
    return ['success' => true, 'message' => 'Регистрация успешна!', 'user_id' => $result['id']];
}

// Функция для входа
function loginUser($email, $password) {
    $user = getOne("SELECT id, name, email, password, role FROM users WHERE email = ?", [$email]);
    
    if (is_array($user) && isset($user['error'])) {
        return ['success' => false, 'message' => 'Ошибка БД: ' . $user['error']];
    }
    
    if (!$user) {
        return ['success' => false, 'message' => 'Пользователь не найден'];
    }
    
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Неверный пароль'];
    }
    
    // Создаём сессию
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    
    // Логируем вход
    insert(
        "INSERT INTO logs (action, user_id, ip_address) VALUES (?, ?, ?)",
        ['login', $user['id'], $_SERVER['REMOTE_ADDR']]
    );
    
    return ['success' => true, 'message' => 'Добро пожаловать!', 'user_id' => $user['id']];
}

// Функция для выхода
function logoutUser() {
    if (isset($_SESSION['user_id'])) {
        insert(
            "INSERT INTO logs (action, user_id, ip_address) VALUES (?, ?, ?)",
            ['logout', $_SESSION['user_id'], $_SERVER['REMOTE_ADDR']]
        );
    }
    
    session_destroy();
    return ['success' => true, 'message' => 'Вы вышли из системы'];
}

// Функция для проверки авторизации
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Функция для получения текущего пользователя
function getCurrentUser() {
    if (isUserLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email']
        ];
    }
    return null;
}

// Функция для проверки, что пользователь админ
function isAdmin() {
    return isUserLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Функция для проверки, что пользователь модератор
function isModerator() {
    return isUserLoggedIn() && isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['moderator', 'admin']);
}

// Функция для получения роли текущего пользователя
function getUserRole() {
    if (isUserLoggedIn() && isset($_SESSION['user_role'])) {
        return $_SESSION['user_role'];
    }
    return 'guest';
}
?>
