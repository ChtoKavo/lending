<?php
// Начинаем сессию ПЕРЕД любым выводом
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';
include 'auth.php';

$message_sent = false;
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");
    $subject = htmlspecialchars($_POST["subject"] ?? "");
    $msg_text = htmlspecialchars($_POST["message"] ?? "");
    
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($msg_text)) {
        $result = insert(
            "INSERT INTO messages (name, email, subject, message, status) VALUES (?, ?, ?, ?, 'new')",
            [$name, $email, $subject, $msg_text]
        );
        
        if (isset($result['error'])) {
            $error_message = 'Ошибка: ' . $result['error'];
        } else {
            $message_sent = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="portfolio.php">Портфолио</a></li>
                <li><a href="about.php">О нас</a></li>
                <li><a href="contact.php" class="active">Контакты</a></li>
                <?php
                    if (isUserLoggedIn()) {
                        $user = getCurrentUser();
                        echo '<li><a href="profile.php">👤 ' . htmlspecialchars($user['name']) . '</a></li>';
                        if (isAdmin()) {
                            echo '<li><a href="admin.php">⚙️ Админ</a></li>';
                        }
                    } else {
                        echo '<li><a href="login.php">Вход</a></li>';
                        echo '<li><a href="register.php">Регистрация</a></li>';
                    }
                ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="page-header">
            <h1>Контакты</h1>
        </section>

        <section class="contact-section">
            <div class="contact-form">
                <h2>Свяжитесь с нами</h2>
                
                <?php
                    if ($message_sent) {
                        echo '<div class="success-message">✓ Спасибо за обращение! Мы свяжемся с вами в ближайшее время.</div>';
                    }
                    
                    if ($error_message) {
                        echo '<div class="error-message">✗ ' . $error_message . '</div>';
                    }
                ?>
                
                <form method="POST" action="contact.php" class="form">
                    <div class="form-group">
                        <label for="name">Ваше имя:</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Ваш email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Тема обращения:</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Сообщение:</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn">Отправить</button>
                </form>
            </div>

            <div class="contact-info">
                <h2>Контактная информация</h2>
                <div class="info-item">
                    <h3>📧 Email</h3>
                    <p><a href="mailto:hello@digitalhub.ru">hello@digitalhub.ru</a></p>
                </div>

                <div class="info-item">
                    <h3>📱 Телефон</h3>
                    <p>+7 (495) 123-45-67</p>
                </div>

                <div class="info-item">
                    <h3>📍 Адрес</h3>
                    <p>Москва, ул. Технологическая, д. 10</p>
                </div>

                <div class="info-item">
                    <h3>⏰ Время работы</h3>
                    <p>Пн-Пт: 10:00 - 19:00</p>
                    <p>Сб-Вс: По согласованию</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 DigitalHub. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
