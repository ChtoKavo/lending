<?php
// Начинаем сессию ПЕРЕД любым выводом
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigitalHub - Цифровые решения</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub</div>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Главная</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="portfolio.php">Портфолио</a></li>
                <li><a href="about.php">О нас</a></li>
                <li><a href="contact.php">Контакты</a></li>
                <?php
                    if (isUserLoggedIn()) {
                        $user = getCurrentUser();
                        echo '<li><a href="profile.php">👤 ' . htmlspecialchars($user['name']) . '</a></li>';
                        if (isAdmin()) {
                            echo '<li><a href="admin.php">📊 Админ</a></li>';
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
        <section class="hero">
            <h1>Трансформируйте ваш бизнес в цифровую эпоху</h1>
            <p>Современные решения для развития вашего предприятия. Веб-разработка, дизайн и консультирование.</p>
            <a href="about.php" class="btn">Узнать больше</a>
        </section>

        <section class="features">
            <h2>Наши услуги</h2>
            <div class="feature-card">
                <h3>💻 Веб-разработка</h3>
                <p>Создание современных и функциональных веб-приложений на базе последних технологий</p>
            </div>
            <div class="feature-card">
                <h3>🎨 UX/UI Дизайн</h3>
                <p>Красивые и интуитивные интерфейсы, которые нравятся пользователям</p>
            </div>
            <div class="feature-card">
                <h3>📊 Консультирование</h3>
                <p>Экспертные советы по цифровой трансформации вашего бизнеса</p>
            </div>
        </section>

        <section class="info">
            <h2>О DigitalHub</h2>
            <p>Мы помогаем компаниям любого размера реализовать свои идеи в цифровом мире. С более чем 10 годами опыта, наша команда готова взяться за самые амбициозные проекты.</p>
            <p>
                <?php 
                    echo "Присоединяйтесь к нам в создании будущего. Дата: " . date('d.m.Y'); 
                ?>
            </p>
        </section>

        <section style="background: var(--primary-black); color: white; padding: 3rem 2rem; text-align: center; margin-top: 3rem;">
            <h2 style="color: white; margin-top: 0;">Готовы начать ваш проект?</h2>
            <p style="font-size: 1.1rem; opacity: 0.9;">Свяжитесь с нами для бесплатной консультации</p>
            <a href="contact.php" class="btn" style="background: white; color: var(--primary-black); border: 2px solid white;">Связаться с нами</a>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 DigitalHub. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
