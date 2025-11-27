<?php
/**
 * Скрипт для инициализации новых таблиц БД
 * Откройте в браузере: http://localhost:8000/init_new_tables.php
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';
include 'init_db.php';

$results = initDatabase();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инициализация БД - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="page-header">
            <h1>🔧 Инициализация БД</h1>
            <p>Создание и подготовка таблиц для новых функций</p>
        </section>

        <section style="background: white; padding: 2rem; border: 1px solid #e0e0e0; max-width: 800px; margin: 2rem auto;">
            <h2>Статус инициализации:</h2>
            
            <?php foreach ($results as $result): ?>
                <div style="padding: 1rem; margin: 1rem 0; border-radius: 0; border: 1px solid #e0e0e0; background: <?php echo $result['status'] === 'success' ? '#e8f5e9' : '#ffebee'; ?>;">
                    <strong><?php echo ucfirst($result['status']); ?>:</strong> <?php echo $result['message']; ?>
                </div>
            <?php endforeach; ?>

            <div style="margin-top: 2rem; padding: 2rem; background: #f8f8f8; border: 1px solid #e0e0e0;">
                <h3>✅ Что было добавлено:</h3>
                <ul style="line-height: 2;">
                    <li>✓ Таблица <strong>reviews</strong> - для отзывов клиентов</li>
                    <li>✓ Таблица <strong>services</strong> - для услуг (6 тестовых услуг)</li>
                    <li>✓ Таблица <strong>portfolio_projects</strong> - для портфолио (6 тестовых проектов)</li>
                    <li>✓ Примеры отзывов в таблице reviews</li>
                </ul>
            </div>

            <div style="margin-top: 2rem;">
                <h3>🚀 Следующие шаги:</h3>
                <p>Теперь вы можете:</p>
                <ol style="line-height: 2;">
                    <li><a href="services.php" style="color: #000; font-weight: bold;">Просмотреть услуги</a> - http://localhost:8000/services.php</li>
                    <li><a href="portfolio.php" style="color: #000; font-weight: bold;">Просмотреть портфолио</a> - http://localhost:8000/portfolio.php</li>
                    <li><a href="reviews.php" style="color: #000; font-weight: bold;">Оставить отзыв</a> - http://localhost:8000/reviews.php (нужна авторизация)</li>
                    <li><a href="contact.php" style="color: #000; font-weight: bold;">Связаться с нами</a> - http://localhost:8000/contact.php</li>
                    <li><a href="index.php" style="color: #000; font-weight: bold;">Вернуться на главную</a> - http://localhost:8000/</li>
                </ol>
            </div>

            <div style="margin-top: 2rem; padding: 1rem; background: #e3f2fd; border: 1px solid #90caf9;">
                <strong>💡 Совет:</strong> Для дальнейшего развития вы можете добавлять услуги и проекты прямо через админ-панель.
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
