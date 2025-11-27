<?php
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
    <title>Услуги - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="services.php" class="active">Услуги</a></li>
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
        <section class="page-header">
            <h1>Наши услуги</h1>
            <p>Полный спектр услуг для цифровой трансформации вашего бизнеса</p>
        </section>

        <section class="services-grid">
            <a href="service-detail.php?id=1" class="service-item" style="cursor: pointer; text-decoration: none; color: inherit; transition: all 0.3s;">
                <div class="service-icon">💻</div>
                <h3>Веб-разработка</h3>
                <p>Создание современных веб-приложений на PHP, JavaScript и других современных технологиях. От простых сайтов до сложных систем управления.</p>
                <ul>
                    <li>● Корпоративные сайты</li>
                    <li>● E-commerce платформы</li>
                    <li>● Системы управления контентом</li>
                    <li>● API разработка</li>
                </ul>
                <div style="color: var(--primary-black); font-weight: bold; margin-top: auto;">Подробнее →</div>
            </a>

            <a href="service-detail.php?id=2" class="service-item" style="cursor: pointer; text-decoration: none; color: inherit; transition: all 0.3s;">
                <div class="service-icon">🎨</div>
                <h3>UX/UI Дизайн</h3>
                <p>Разработка красивых и интуитивных интерфейсов. Мы создаём дизайн, который не только выглядит хорошо, но и удобен в использовании.</p>
                <ul>
                    <li>● Дизайн интерфейсов</li>
                    <li>● Прототипирование</li>
                    <li>● Брендинг</li>
                    <li>● Мобильные приложения</li>
                </ul>
                <div style="color: var(--primary-black); font-weight: bold; margin-top: auto;">Подробнее →</div>
            </a>

            <a href="service-detail.php?id=3" class="service-item" style="cursor: pointer; text-decoration: none; color: inherit; transition: all 0.3s;">
                <div class="service-icon">📱</div>
                <h3>Мобильная разработка</h3>
                <p>Создание нативных и кроссплатформенных мобильных приложений для iOS и Android с современным функционалом.</p>
                <ul>
                    <li>● iOS приложения</li>
                    <li>● Android приложения</li>
                    <li>● React Native</li>
                    <li>● Flutter приложения</li>
                </ul>
                <div style="color: var(--primary-black); font-weight: bold; margin-top: auto;">Подробнее →</div>
            </a>

            <a href="service-detail.php?id=4" class="service-item" style="cursor: pointer; text-decoration: none; color: inherit; transition: all 0.3s;">
                <div class="service-icon">🔍</div>
                <h3>SEO Оптимизация</h3>
                <p>Продвижение вашего сайта в поисковых системах. Мы помогаем вашему бизнесу быть найденным нужными клиентами.</p>
                <ul>
                    <li>● Технический SEO</li>
                    <li>● Контент-маркетинг</li>
                    <li>● Ссылочное построение</li>
                    <li>● Аналитика и отчётность</li>
                </ul>
                <div style="color: var(--primary-black); font-weight: bold; margin-top: auto;">Подробнее →</div>
            </a>

            <a href="service-detail.php?id=5" class="service-item" style="cursor: pointer; text-decoration: none; color: inherit; transition: all 0.3s;">
                <div class="service-icon">⚙️</div>
                <h3>Консультирование</h3>
                <p>Экспертная консультация по цифровой трансформации, выбору технологий и стратегии развития вашего IT проекта.</p>
                <ul>
                    <li>● Технологический аудит</li>
                    <li>● Планирование проектов</li>
                    <li>● Выбор инструментов</li>
                    <li>● Оптимизация процессов</li>
                </ul>
                <div style="color: var(--primary-black); font-weight: bold; margin-top: auto;">Подробнее →</div>
            </a>

            <a href="service-detail.php?id=6" class="service-item" style="cursor: pointer; text-decoration: none; color: inherit; transition: all 0.3s;">
                <div class="service-icon">🛡️</div>
                <h3>Безопасность и поддержка</h3>
                <p>Постоянная техническая поддержка, обновление безопасности и оптимизация производительности вашей системы.</p>
                <ul>
                    <li>● Круглосуточная поддержка</li>
                    <li>● Обновление безопасности</li>
                    <li>● Резервное копирование</li>
                    <li>● Мониторинг системы</li>
                </ul>
                <div style="color: var(--primary-black); font-weight: bold; margin-top: auto;">Подробнее →</div>
            </a>
        </section>

        <section class="pricing">
            <h2>Примерное ценообразование</h2>
            <p>Цены зависят от сложности проекта. Мы предложим индивидуальный расчёт после обсуждения требований.</p>
            
            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3>Стартап</h3>
                    <p class="price">от 150 000 ₽</p>
                    <ul>
                        <li>● Простой сайт</li>
                        <li>● 5 страниц</li>
                        <li>● Базовый дизайн</li>
                        <li>● 1 месяц поддержки</li>
                    </ul>
                </div>

                <div class="pricing-card">
                    <h3>Профессиональный</h3>
                    <p class="price">от 500 000 ₽</p>
                    <ul>
                        <li>● Сложное веб-приложение</li>
                        <li>● Авторский дизайн</li>
                        <li>● База данных</li>
                        <li>● 6 месяцев поддержки</li>
                    </ul>
                </div>

                <div class="pricing-card">
                    <h3>Предприятие</h3>
                    <p class="price">Индивидуально</p>
                    <ul>
                        <li>● Комплексные решения</li>
                        <li>● Интеграции</li>
                        <li>● Консультирование</li>
                        <li>● Постоянная поддержка</li>
                    </ul>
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
