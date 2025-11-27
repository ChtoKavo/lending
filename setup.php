<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инициализация БД - Простой PHP Сайт</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">MyPHPSite</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="setup.php" class="active">Установка БД</a></li>
            </ul>
        </div>
    </nav>

    <main class="init-container">
        <h1>🔧 Настройка базы данных</h1>

        <?php
            include 'config.php';

            // Проверяем подключение
            echo '<div class="status info"><strong>Проверка подключения к БД...</strong></div>';

            if ($conn->connect_error) {
                echo '<div class="status error"><strong>❌ Ошибка подключения:</strong> ' . $conn->connect_error . '</div>';
                echo '<p>Проверьте параметры подключения в файле <code>config.php</code>:</p>';
                echo '<div class="code-box">
                    DB_HOST: ' . DB_HOST . '<br>
                    DB_USER: ' . DB_USER . '<br>
                    DB_NAME: ' . DB_NAME . '<br>
                </div>';
            } else {
                echo '<div class="status success"><strong>✓ Подключение успешно!</strong></div>';

                // Создаём таблицы
                echo '<div class="status info"><strong>Создание таблиц...</strong></div>';

                include 'init_db.php';
                $init_results = initDatabase();

                foreach ($init_results as $result) {
                    $class = ($result['status'] === 'success') ? 'success' : 'error';
                    echo '<div class="status ' . $class . '">' . $result['message'] . '</div>';
                }

                echo '<div class="status success"><strong>✓ Установка завершена!</strong></div>';

                echo '<h2>Тестовые учётные данные:</h2>';
                echo '<div class="code-box">
                    <strong>Администратор:</strong><br>
                    Email: admin@example.com<br>
                    Пароль: admin123<br><br>
                    <strong>Пользователь:</strong><br>
                    Email: user@example.com<br>
                    Пароль: user123
                </div>';

                echo '<h2>Следующие шаги:</h2>';
                echo '<ul>
                    <li><a href="admin.php" style="color: #000000; text-decoration: none;"><strong>→ Перейти на админ-панель</strong></a></li>
                    <li><a href="index.php" style="color: #000000; text-decoration: none;"><strong>→ Перейти на главную</strong></a></li>
                </ul>';
            }
        ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 MyPHPSite. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
