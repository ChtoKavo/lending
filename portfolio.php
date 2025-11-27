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
    <title>Портфолио - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="services.php">Услуги</a></li>
                <li><a href="portfolio.php" class="active">Портфолио</a></li>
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
            <h1>Наши работы</h1>
            <p>Примеры успешных проектов, реализованных нашей командой</p>
        </section>

        <section class="portfolio-grid">
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 250px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">💼</div>
                </div>
                <h3>E-commerce Платформа для одежды</h3>
                <p class="portfolio-category">Веб-разработка</p>
                <p>Создали полнофункциональный интернет-магазин с системой управления товарами, обработкой платежей и админ-панелью.</p>
                <div class="portfolio-meta">
                    <span>🛠️ PHP, MySQL, JavaScript</span>
                    <span>📅 2024</span>
                </div>
            </div>

            <div class="portfolio-item">
                <div class="portfolio-image">
                    <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); height: 250px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">📱</div>
                </div>
                <h3>Мобильное приложение для доставки</h3>
                <p class="portfolio-category">Мобильная разработка</p>
                <p>Разработали iOS и Android приложение для сервиса доставки еды с системой отслеживания и оценки заказов.</p>
                <div class="portfolio-meta">
                    <span>🛠️ React Native, Firebase</span>
                    <span>📅 2023</span>
                </div>
            </div>

            <div class="portfolio-item">
                <div class="portfolio-image">
                    <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); height: 250px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🎨</div>
                </div>
                <h3>Брендинг и дизайн для стартапа</h3>
                <p class="portfolio-category">UX/UI Дизайн</p>
                <p>Разработали полный стиль бренда, включая логотип, палитру цветов и элементы интерфейса для нового финтех-стартапа.</p>
                <div class="portfolio-meta">
                    <span>🛠️ Figma, Adobe XD</span>
                    <span>📅 2024</span>
                </div>
            </div>

            <div class="portfolio-item">
                <div class="portfolio-image">
                    <div style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); height: 250px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🏢</div>
                </div>
                <h3>Корпоративный портал для компании</h3>
                <p class="portfolio-category">Веб-разработка</p>
                <p>Создали внутренний портал сотрудников с системой управления документами, календарём и чатом для общения.</p>
                <div class="portfolio-meta">
                    <span>🛠️ PHP, PostgreSQL, Vue.js</span>
                    <span>📅 2023</span>
                </div>
            </div>

            <div class="portfolio-item">
                <div class="portfolio-image">
                    <div style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); height: 250px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🎓</div>
                </div>
                <h3>Платформа онлайн-обучения</h3>
                <p class="portfolio-category">Веб-разработка</p>
                <p>Разработали платформу для проведения онлайн-курсов с видео, тестами, сертификатами и системой рейтинга.</p>
                <div class="portfolio-meta">
                    <span>🛠️ Laravel, React, Stripe</span>
                    <span>📅 2024</span>
                </div>
            </div>

            <div class="portfolio-item">
                <div class="portfolio-image">
                    <div style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); height: 250px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">📊</div>
                </div>
                <h3>Система аналитики для маркетинга</h3>
                <p class="portfolio-category">Веб-разработка</p>
                <p>Создали систему для анализа маркетинговых кампаний с интерактивными графиками, отчётами и экспортом данных.</p>
                <div class="portfolio-meta">
                    <span>🛠️ PHP, MongoDB, Chart.js</span>
                    <span>📅 2023</span>
                </div>
            </div>
        </section>

        <section class="info" style="margin-top: 4rem; background: white; padding: 2rem; border: 1px solid #e0e0e0;">
            <h2>Статистика</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 2rem;">
                <div style="text-align: center;">
                    <p style="font-size: 2.5rem; font-weight: bold; color: #000000;">150+</p>
                    <p style="color: #666;">Успешно реализованных проектов</p>
                </div>
                <div style="text-align: center;">
                    <p style="font-size: 2.5rem; font-weight: bold; color: #000000;">50+</p>
                    <p style="color: #666;">Постоянных клиентов</p>
                </div>
                <div style="text-align: center;">
                    <p style="font-size: 2.5rem; font-weight: bold; color: #000000;">10+</p>
                    <p style="color: #666;">Лет опыта</p>
                </div>
                <div style="text-align: center;">
                    <p style="font-size: 2.5rem; font-weight: bold; color: #000000;">24/7</p>
                    <p style="color: #666;">Техническая поддержка</p>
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
