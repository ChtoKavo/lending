<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';
include 'auth.php';

// Получаем ID услуги из URL
$service_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($service_id == 0) {
    header('Location: services.php');
    exit;
}

// Получаем данные услуги из БД
$service = getOne("SELECT * FROM services WHERE id = ?", [$service_id]);

if (!$service) {
    // Если услуги нет в БД, используем тестовые данные
    $services_data = [
        1 => [
            'title' => 'Веб-разработка',
            'description' => 'Создание современных веб-приложений на PHP, JavaScript и других технологиях. От простых сайтов до сложных систем управления.',
            'icon' => '💻',
            'price_from' => 150000,
            'full_description' => 'Наша компания специализируется на разработке полнофункциональных веб-приложений с использованием современных технологий и лучших практик разработки.

Мы создаём:
• Корпоративные сайты
• E-commerce платформы
• Системы управления контентом
• API разработка
• SPA приложения на React и Vue.js
• Прогрессивные веб-приложения (PWA)

Каждый проект разрабатывается с учётом ваших уникальных требований и лучших практик индустрии. Мы обеспечиваем высокую производительность, безопасность и масштабируемость ваших приложений.'
        ],
        2 => [
            'title' => 'UX/UI Дизайн',
            'description' => 'Разработка красивых и интуитивных интерфейсов. Мы создаём дизайн, который не только выглядит хорошо, но и удобен в использовании.',
            'icon' => '🎨',
            'price_from' => 100000,
            'full_description' => 'Профессиональный дизайн - это ключ к успеху вашего продукта. Мы создаём интерфейсы, которые привлекают пользователей и помогают им достичь своих целей.

Наши услуги включают:
• Дизайн интерфейсов веб-приложений
• Мобильный UI/UX дизайн
• Прототипирование и wireframing
• Брендинг и фирменный стиль
• Дизайн-система для масштабируемых проектов
• Usability тестирование

Мы следуем принципам человеко-ориентированного дизайна (HCD) и используем инструменты как Figma, Adobe XD и Sketch для создания прототипов.'
        ],
        3 => [
            'title' => 'Мобильная разработка',
            'description' => 'Создание нативных и кроссплатформенных мобильных приложений для iOS и Android с современным функционалом.',
            'icon' => '📱',
            'price_from' => 200000,
            'full_description' => 'Мобильные приложения - это необходимость в современном мире. Мы разрабатываем приложения, которые работают идеально на любом устройстве.

Мы работаем с:
• Native iOS разработка (Swift)
• Native Android разработка (Kotlin)
• React Native кроссплатформенные приложения
• Flutter приложения
• Интеграция с API и облачными сервисами
• Оптимизация производительности

Каждое приложение проходит тщательное тестирование и оптимизацию перед выпуском в App Store или Google Play.'
        ],
        4 => [
            'title' => 'SEO Оптимизация',
            'description' => 'Продвижение вашего сайта в поисковых системах. Мы помогаем вашему бизнесу быть найденным нужными клиентами.',
            'icon' => '🔍',
            'price_from' => 50000,
            'full_description' => 'SEO - это инвестиция в долгосрочный успех вашего бизнеса. Мы используем проверенные методики для повышения видимости вашего сайта в поисковых системах.

Наш подход включает:
• Технический SEO аудит
• Оптимизация структуры сайта
• Контент-маркетинг и SEO копирайтинг
• Ссылочное построение (link building)
• Локальное SEO
• Анализ конкурентов
• Мониторинг и отчётность

Мы гарантируем белые методики (White Hat SEO) и долгосрочные результаты.'
        ],
        5 => [
            'title' => 'Консультирование',
            'description' => 'Экспертная консультация по цифровой трансформации, выбору технологий и стратегии развития вашего IT проекта.',
            'icon' => '⚙️',
            'price_from' => 75000,
            'full_description' => 'Цифровая трансформация - это сложный процесс. Мы помогаем компаниям выбрать правильное направление и технологии для развития.

Консультирование включает:
• Технологический аудит вашей текущей инфраструктуры
• Анализ бизнес-требований и постановка целей
• Разработка дорожной карты (roadmap)
• Выбор оптимальных технологических решений
• Оценка затрат и сроков реализации
• Управление проектом и переходом
• Поддержка внедрения новых систем

Наш опыт позволяет избежать дорогостоящих ошибок и ускорить трансформацию вашего бизнеса.'
        ],
        6 => [
            'title' => 'Безопасность и поддержка',
            'description' => 'Постоянная техническая поддержка, обновление безопасности и оптимизация производительности вашей системы.',
            'icon' => '🛡️',
            'price_from' => 30000,
            'full_description' => 'Ваше приложение не может работать в режиме "установи и забудь". Мы обеспечиваем постоянный мониторинг и поддержку.

Услуга включает:
• Круглосуточная техническая поддержка (24/7)
• Мониторинг производительности и disponibility
• Своевременные обновления безопасности
• Резервное копирование данных
• Восстановление после сбоев
• Оптимизация производительности
• Обновления функционала и исправление ошибок

Мы гарантируем время отклика и качество обслуживания.'
        ]
    ];
    
    if (isset($services_data[$service_id])) {
        $service = $services_data[$service_id];
        $service['id'] = $service_id;
    } else {
        header('Location: services.php');
        exit;
    }
}

// Получаем отзывы для этой услуги
$reviews = getResults("SELECT r.*, u.name FROM reviews r LEFT JOIN users u ON r.user_id = u.id WHERE r.project = ? ORDER BY r.created_at DESC LIMIT 5", [$service['title'] ?? 'Unknown']);

if (!$reviews) {
    $reviews = [];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['title'] ?? 'Услуга'); ?> - DigitalHub</title>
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
            <div style="text-align: center;">
                <div style="font-size: 4rem; margin-bottom: 1rem;"><?php echo $service['icon'] ?? '📦'; ?></div>
                <h1><?php echo htmlspecialchars($service['title']); ?></h1>
                <p style="font-size: 1.2rem; color: var(--text-secondary);">
                    от <span style="font-weight: bold; color: var(--primary-black); font-size: 1.5rem;">
                        <?php echo number_format($service['price_from'] ?? 0, 0, ',', ' '); ?> ₽
                    </span>
                </p>
            </div>
        </section>

        <section style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin: 3rem 0;">
            <div>
                <section class="content">
                    <h2>Описание</h2>
                    <p><?php echo nl2br(htmlspecialchars($service['full_description'] ?? $service['description'])); ?></p>
                </section>

                <section class="content" style="margin-top: 2rem;">
                    <h2>Отзывы клиентов</h2>
                    <div id="reviews-container" class="reviews-list">
                        <?php if (count($reviews) > 0): ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="review-card">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                        <div>
                                            <h4 style="margin: 0; color: #000;"><?php echo htmlspecialchars($review['name']); ?></h4>
                                            <p style="margin: 0.25rem 0 0 0; color: #666; font-size: 0.9rem;"><?php echo date('d.m.Y', strtotime($review['created_at'])); ?></p>
                                        </div>
                                        <span style="color: #f39c12; font-size: 1.3rem;">
                                            <?php echo str_repeat('⭐', $review['rating']); ?>
                                        </span>
                                    </div>
                                    <p style="margin: 1rem 0; line-height: 1.6; color: var(--text-secondary);">
                                        <?php echo htmlspecialchars($review['review']); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color: var(--text-secondary); font-style: italic;" id="no-reviews-message">Отзывов пока нет. Будьте первым!</p>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <aside>
                <section style="background: var(--primary-black); color: white; padding: 2rem;">
                    <h3 style="margin-top: 0; color: white;">Заказать услугу</h3>
                    <p>Свяжитесь с нами для обсуждения деталей и получения индивидуального предложения.</p>
                    
                    <a href="contact.php" class="btn" style="background: white; color: var(--primary-black); border: 2px solid white; width: 100%; text-align: center; display: block; margin: 1rem 0;">
                        Связаться
                    </a>

                    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.2);">
                        <h4 style="color: white; margin-top: 0;">Что входит:</h4>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <li style="padding: 0.5rem 0; display: flex; gap: 0.5rem;">
                                <span style="font-weight: bold; color: white;">●</span>
                                <span>Профессиональный подход</span>
                            </li>
                            <li style="padding: 0.5rem 0; display: flex; gap: 0.5rem;">
                                <span style="font-weight: bold; color: white;">●</span>
                                <span>Гарантия качества</span>
                            </li>
                            <li style="padding: 0.5rem 0; display: flex; gap: 0.5rem;">
                                <span style="font-weight: bold; color: white;">●</span>
                                <span>Поддержка после запуска</span>
                            </li>
                            <li style="padding: 0.5rem 0; display: flex; gap: 0.5rem;">
                                <span style="font-weight: bold; color: white;">●</span>
                                <span>Индивидуальный подход</span>
                            </li>
                        </ul>
                    </div>
                </section>

                <?php if (isUserLoggedIn()): ?>
                    <section style="background: white; padding: 2rem; border: 1px solid var(--border-color); margin-top: 1.5rem;">
                        <h3>Оставить отзыв</h3>
                        <form id="review-form">
                            <input type="hidden" name="project" value="<?php echo htmlspecialchars($service['title']); ?>">
                            
                            <div class="form-group">
                                <label for="rating">Оценка:</label>
                                <select id="rating" name="rating" required style="padding: 0.85rem; border: 1px solid var(--border-color); width: 100%;">
                                    <option value="">Выберите</option>
                                    <option value="5">⭐⭐⭐⭐⭐ Отлично (5)</option>
                                    <option value="4">⭐⭐⭐⭐ Хорошо (4)</option>
                                    <option value="3">⭐⭐⭐ Нормально (3)</option>
                                    <option value="2">⭐⭐ Плохо (2)</option>
                                    <option value="1">⭐ Очень плохо (1)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="review">Ваш отзыв:</label>
                                <textarea id="review" name="review" rows="4" required style="padding: 0.85rem; border: 1px solid var(--border-color); width: 100%; font-family: inherit;"></textarea>
                            </div>

                            <button type="submit" class="btn" style="width: 100%; text-align: center;">Отправить</button>
                            <div id="form-message" style="margin-top: 1rem; padding: 1rem; text-align: center; display: none; border-radius: 4px; font-weight: 500;"></div>
                        </form>
                    </section>
                <?php else: ?>
                    <section style="background: #f0f0f0; padding: 2rem; border: 1px solid var(--border-color); margin-top: 1.5rem; text-align: center;">
                        <p style="margin-top: 0; color: var(--text-secondary);">Чтобы оставить отзыв, необходимо авторизоваться</p>
                        <a href="login.php" class="btn" style="background: var(--primary-black); margin-top: 1rem;">Войти</a>
                    </section>
                <?php endif; ?>

            </aside>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 DigitalHub. Все права защищены.</p>
        </div>
    </footer>

    <style>
        @media (max-width: 768px) {
            section[style*="display: grid"] {
                grid-template-columns: 1fr !important;
            }
            
            section[style*="position: sticky"] {
                position: static !important;
            }
        }
    </style>

    <script>
        // AJAX обработка отправки отзыва
        const reviewForm = document.getElementById('review-form');
        if (reviewForm) {
            reviewForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const messageDiv = document.getElementById('form-message');
                
                fetch('reviews_api.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    messageDiv.style.display = 'block';
                    
                    if (data.status === 'success') {
                        messageDiv.style.backgroundColor = '#d4edda';
                        messageDiv.style.color = '#155724';
                        messageDiv.style.borderLeft = '4px solid #28a745';
                        messageDiv.textContent = data.message;
                        
                        // Очищаем форму
                        reviewForm.reset();
                        
                        // Перезагружаем отзывы через 2 секунды
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        messageDiv.style.backgroundColor = '#f8d7da';
                        messageDiv.style.color = '#721c24';
                        messageDiv.style.borderLeft = '4px solid #f5c6cb';
                        messageDiv.textContent = 'Ошибка: ' + data.message;
                    }
                    
                    // Скрываем сообщение через 5 секунд
                    setTimeout(() => {
                        messageDiv.style.display = 'none';
                    }, 5000);
                })
                .catch(error => {
                    console.error('Error:', error);
                    messageDiv.style.display = 'block';
                    messageDiv.style.backgroundColor = '#f8d7da';
                    messageDiv.style.color = '#721c24';
                    messageDiv.style.borderLeft = '4px solid #f5c6cb';
                    messageDiv.textContent = 'Ошибка при отправке отзыва';
                });
            });
        }
    </script>
</body>
</html>
