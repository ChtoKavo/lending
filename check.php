<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Проверка подключения - Простой PHP Сайт</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">MyPHPSite</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="check.php" class="active">Проверка</a></li>
            </ul>
        </div>
    </nav>

    <main class="check-container">
        <h1>🔍 Проверка системы</h1>

        <?php
            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            // Проверка PHP
            echo '<div class="check-item success">';
            echo '<span class="check-icon">✓</span>';
            echo '<div><strong>PHP:</strong> ' . phpversion() . '</div>';
            echo '</div>';

            // Проверка расширений
            $extensions = ['mysqli', 'json', 'session', 'pdo'];
            foreach ($extensions as $ext) {
                if (extension_loaded($ext)) {
                    echo '<div class="check-item success">';
                    echo '<span class="check-icon">✓</span>';
                    echo '<div><strong>Расширение ' . strtoupper($ext) . ':</strong> Установлено</div>';
                    echo '</div>';
                } else {
                    echo '<div class="check-item error">';
                    echo '<span class="check-icon">✗</span>';
                    echo '<div><strong>Расширение ' . strtoupper($ext) . ':</strong> НЕ установлено</div>';
                    echo '</div>';
                }
            }

            // Проверка файлов
            $files = ['config.php', 'auth.php', 'register_api.php', 'login_api.php'];
            foreach ($files as $file) {
                if (file_exists($file)) {
                    echo '<div class="check-item success">';
                    echo '<span class="check-icon">✓</span>';
                    echo '<div><strong>Файл ' . $file . ':</strong> Найден</div>';
                    echo '</div>';
                } else {
                    echo '<div class="check-item error">';
                    echo '<span class="check-icon">✗</span>';
                    echo '<div><strong>Файл ' . $file . ':</strong> НЕ найден</div>';
                    echo '</div>';
                }
            }

            // Проверка БД
            echo '<h2 style="color: #000000; margin-top: 2rem;">Проверка подключения к БД</h2>';

            $db_host = '151.241.228.247';
            $db_user = 'admin';
            $db_pass = 'root';
            $db_name = 'app_db';
            $db_port = 3306;

            echo '<div class="code-box">';
            echo 'Попытка подключения к: ' . $db_host . ':' . $db_port . '<br>';
            echo 'Пользователь: ' . $db_user . '<br>';
            echo 'База данных: ' . $db_name;
            echo '</div>';

            $conn = @new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);

            if ($conn->connect_error) {
                echo '<div class="check-item error">';
                echo '<span class="check-icon">✗</span>';
                echo '<div>';
                echo '<strong>Ошибка подключения к БД:</strong><br>';
                echo htmlspecialchars($conn->connect_error);
                echo '</div>';
                echo '</div>';

                echo '<div class="check-item info" style="margin-top: 2rem;">';
                echo '<span class="check-icon">ℹ️</span>';
                echo '<div>';
                echo '<strong>Решение:</strong><br>';
                echo '1. Проверьте, что сервер БД 151.241.228.247 доступен<br>';
                echo '2. Убедитесь в правильности учётных данных<br>';
                echo '3. Проверьте, что база данных app_db создана<br>';
                echo '4. Убедитесь, что порт 3306 открыт';
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="check-item success">';
                echo '<span class="check-icon">✓</span>';
                echo '<div><strong>Подключение к БД успешно!</strong></div>';
                echo '</div>';

                // Проверка таблиц
                $result = $conn->query("SHOW TABLES");
                $tables = [];
                while ($row = $result->fetch_row()) {
                    $tables[] = $row[0];
                }

                if (count($tables) > 0) {
                    echo '<div class="check-item success">';
                    echo '<span class="check-icon">✓</span>';
                    echo '<div><strong>Таблицы найдены:</strong> ' . implode(', ', $tables) . '</div>';
                    echo '</div>';

                    // Проверка пользователей
                    $result = $conn->query("SELECT COUNT(*) as count FROM users");
                    $row = $result->fetch_assoc();
                    echo '<div class="check-item info">';
                    echo '<span class="check-icon">ℹ️</span>';
                    echo '<div><strong>Пользователей в БД:</strong> ' . $row['count'] . '</div>';
                    echo '</div>';
                } else {
                    echo '<div class="check-item error">';
                    echo '<span class="check-icon">✗</span>';
                    echo '<div>';
                    echo '<strong>Таблицы не найдены!</strong><br>';
                    echo 'Перейдите на <a href="setup.php" style="color: #dc3545; font-weight: bold;">страницу инициализации</a>';
                    echo '</div>';
                    echo '</div>';
                }

                $conn->close();
            }
        ?>

        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #eee;">
            <h2 style="color: #000000;">Полезные ссылки</h2>
            <ul>
                <li><a href="setup.php" style="color: #000000; text-decoration: none;">🔧 Инициализация БД</a></li>
                <li><a href="register.php" style="color: #000000; text-decoration: none;">📝 Регистрация</a></li>
                <li><a href="login.php" style="color: #000000; text-decoration: none;">🔐 Вход</a></li>
                <li><a href="index.php" style="color: #000000; text-decoration: none;">🏠 Главная страница</a></li>
            </ul>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 MyPHPSite. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
