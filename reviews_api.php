<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';
include 'auth.php';

header('Content-Type: application/json');

if (!isUserLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Необходимо авторизоваться']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Только POST запросы']);
    exit;
}

$project = isset($_POST['project']) ? trim($_POST['project']) : '';
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
$review = isset($_POST['review']) ? trim($_POST['review']) : '';
$user = getCurrentUser();

if (empty($project) || empty($review) || $rating < 1 || $rating > 5) {
    echo json_encode(['status' => 'error', 'message' => 'Заполните все поля корректно']);
    exit;
}

// Проверяем наличие таблицы reviews
try {
    $check = $GLOBALS['conn']->query("SHOW TABLES LIKE 'reviews'");
    if ($check && $check->num_rows == 0) {
        // Создаём таблицу если её нет
        $GLOBALS['conn']->query("
            CREATE TABLE reviews (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                project VARCHAR(255) NOT NULL,
                rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
                review TEXT NOT NULL,
                status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    // Сохраняем отзыв
    $stmt = $GLOBALS['conn']->prepare("INSERT INTO reviews (user_id, project, rating, review, status) VALUES (?, ?, ?, ?, 'approved')");
    
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Ошибка БД: ' . $GLOBALS['conn']->error]);
        exit;
    }
    
    $stmt->bind_param('isis', $user['id'], $project, $rating, $review);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Спасибо за отзыв! Он опубликован.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Ошибка при сохранении: ' . $stmt->error]);
    }
    
    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Ошибка: ' . $e->getMessage()]);
}
?>
