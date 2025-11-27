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
    <title>О нас - DigitalHub</title>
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
                <li><a href="about.php" class="active">О нас</a></li>
                <li><a href="contact.php">Контакты</a></li>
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
            <h1>О нас</h1>
        </section>

        <section class="content">
            <h2>Кто мы?</h2>
            <p>
                DigitalHub - это современное цифровое агентство, специализирующееся на веб-разработке, дизайне и цифровой консультации.
                Наша миссия - помочь компаниям адаптироваться к цифровому миру и достичь своих целей.
            </p>

            <h2>Наша история</h2>
            <p>
                Компания DigitalHub была основана в 2015 году группой энтузиастов, которые верили в силу технологий.
                За годы работы мы реализовали более 500 проектов для клиентов из разных отраслей.
            </p>

            <h2>Наша философия</h2>
            <p>
                Мы верим, что каждый бизнес уникален и требует индивидуального подхода.
                Наша команда работает в тесном сотрудничестве с клиентами, чтобы понять их потребности и превзойти ожидания.
            </p>

            <h3>Почему выбирают нас</h3>
            <ul>
                <li>● Опытная команда профессионалов с многолетним стажем</li>
                <li>● Использование современных технологий и лучших практик</li>
                <li>● Индивидуальный подход к каждому проекту</li>
                <li>● Гарантия качества и своевременного выполнения</li>
                <li>● Постоянная поддержка после запуска проекта</li>
                <li>● Конкурентные цены и гибкие условия сотрудничества</li>
            </ul>

            <p>
                <?php
                    echo "Присоединитесь к сотням довольных клиентов DigitalHub!";
                ?>
            </p>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 DigitalHub. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
