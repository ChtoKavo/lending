<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';
include 'auth.php';

// Проверяем, авторизован ли пользователь
if (!isUserLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();

// Проверяем хорошие ли отзывы
$review_status = isset($_POST['review_status']) ? $_POST['review_status'] : 'all';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оставить отзыв - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="portfolio.php">Портфолио</a></li>
                <li><a href="about.php">О нас</a></li>
                <li><a href="contact.php">Контакты</a></li>
                <li><a href="profile.php">👤 <?php echo htmlspecialchars($user['name']); ?></a></li>
                <?php if (isAdmin()): ?>
                    <li><a href="admin.php">📊 Админ</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="page-header">
            <h1>Поделитесь впечатлениями</h1>
            <p>Расскажите о вашем опыте работы с DigitalHub</p>
        </section>

        <section class="auth-container" style="max-width: 600px;">
            <h2>Оставить отзыв</h2>
            
            <form method="POST" action="reviews_api.php" class="form">
                <div class="form-group">
                    <label for="project">Проект/Услуга:</label>
                    <input type="text" id="project" name="project" placeholder="Название вашего проекта" required>
                </div>

                <div class="form-group">
                    <label for="rating">Оценка:</label>
                    <select id="rating" name="rating" required style="padding: 0.85rem; border: 1px solid var(--border-color); width: 100%;">
                        <option value="">Выберите оценку</option>
                        <option value="5">⭐⭐⭐⭐⭐ Отлично (5)</option>
                        <option value="4">⭐⭐⭐⭐ Хорошо (4)</option>
                        <option value="3">⭐⭐⭐ Нормально (3)</option>
                        <option value="2">⭐⭐ Плохо (2)</option>
                        <option value="1">⭐ Очень плохо (1)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="review">Ваш отзыв:</label>
                    <textarea id="review" name="review" placeholder="Расскажите подробнее о вашем опыте..." rows="6" required style="padding: 0.85rem; border: 1px solid var(--border-color); width: 100%; font-family: inherit;"></textarea>
                </div>

                <button type="submit" class="btn">Отправить отзыв</button>
            </form>
        </section>

        <section class="info" style="margin-top: 4rem; background: white; padding: 2rem; border: 1px solid #e0e0e0;">
            <h2>Отзывы наших клиентов</h2>
            <div class="reviews-list">
                <div class="review-card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <h4 style="margin: 0; color: #000;">Иван Петров</h4>
                        <span style="color: #f39c12; font-size: 1.1rem;">⭐⭐⭐⭐⭐</span>
                    </div>
                    <p style="color: #666; font-size: 0.9rem; margin: 0.5rem 0;">Проект: E-commerce платформа</p>
                    <p>Отличная работа! Команда DigitalHub создала для нас превосходный интернет-магазин. Они были внимательны к деталям и очень быстро реагировали на наши пожелания. Рекомендуем!</p>
                </div>

                <div class="review-card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <h4 style="margin: 0; color: #000;">Мария Сидорова</h4>
                        <span style="color: #f39c12; font-size: 1.1rem;">⭐⭐⭐⭐</span>
                    </div>
                    <p style="color: #666; font-size: 0.9rem; margin: 0.5rem 0;">Проект: Мобильное приложение</p>
                    <p>Компания провела хороший аудит нашего проекта и предложила подходящие решения. Разработка заняла ожидаемое время. В целом, доволен результатом.</p>
                </div>

                <div class="review-card">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <h4 style="margin: 0; color: #000;">Алексей Иванов</h4>
                        <span style="color: #f39c12; font-size: 1.1rem;">⭐⭐⭐⭐⭐</span>
                    </div>
                    <p style="color: #666; font-size: 0.9rem; margin: 0.5rem 0;">Проект: Консультирование</p>
                    <p>Получили качественную консультацию по цифровой трансформации. Эксперты компании дали нам четкую дорожную карту. Очень помогло в развитии бизнеса!</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 DigitalHub. Все права защищены.</p>
        </div>
    </footer>

    <style>
        .review-card {
            background: white;
            padding: 1.5rem;
            margin: 1rem 0;
            border: 1px solid var(--border-color);
            border-radius: 0;
            transition: var(--transition);
        }

        .review-card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .review-card p {
            margin: 0.75rem 0;
            line-height: 1.6;
            color: var(--text-secondary);
        }

        .reviews-list {
            margin-top: 2rem;
        }
    </style>
</body>
</html>
