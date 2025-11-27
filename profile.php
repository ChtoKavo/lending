<?php
// Начинаем сессию ПЕРЕД любым выводом
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';

// Проверяем, авторизован ли пользователь
if (!isUserLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();

// Получаем полные данные пользователя из БД
$full_user = getOne("SELECT * FROM users WHERE id = ?", [$user['id']]);

// Если пользователь не найден в БД, выходим
if (!$full_user || (is_array($full_user) && isset($full_user['error']))) {
    // Сессия поддельная, выходим
    session_destroy();
    header('Location: login.php?error=user_not_found');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="about.php">О нас</a></li>
                <li><a href="contact.php">Контакты</a></li>
                <li><a href="profile.php" class="active">Профиль</a></li>
            </ul>
        </div>
    </nav>

    <main class="container profile-container">
        <div class="profile-header">
            <h1>👋 Добро пожаловать, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            <p>Ваш профиль</p>
        </div>

        <div class="profile-content">
            <div class="profile-card">
                <h2>👤 Личная информация</h2>
                <ul class="profile-info">
                    <li>
                        <strong>Имя:</strong>
                        <span><?php echo htmlspecialchars($full_user['name']); ?></span>
                    </li>
                    <li>
                        <strong>Email:</strong>
                        <span><?php echo htmlspecialchars($full_user['email']); ?></span>
                    </li>
                    <li>
                        <strong>Телефон:</strong>
                        <span><?php echo htmlspecialchars($full_user['phone'] ?? 'Не указан'); ?></span>
                    </li>
                    <li>
                        <strong>Аккаунт создан:</strong>
                        <span><?php echo date('d.m.Y H:i', strtotime($full_user['created_at'])); ?></span>
                    </li>
                </ul>
            </div>

            <div class="profile-card">
                <h2>📊 Статистика</h2>
                <ul class="profile-info">
                    <li>
                        <strong>ID пользователя:</strong>
                        <span>#<?php echo $user['id']; ?></span>
                    </li>
                    <li>
                        <strong>Статус:</strong>
                        <span><?php echo isAdmin() ? '👑 Администратор' : '👤 Пользователь'; ?></span>
                    </li>
                    <li>
                        <strong>IP адрес:</strong>
                        <span><?php echo $_SERVER['REMOTE_ADDR']; ?></span>
                    </li>
                    <li>
                        <strong>Последний визит:</strong>
                        <span><?php echo date('d.m.Y H:i'); ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <?php
            // Получаем логи активности
            $logs = getResults(
                "SELECT * FROM logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 10",
                [$user['id']]
            );
        ?>

        <div class="activity-log">
            <h2>📋 История активности</h2>
            <?php if (!empty($logs) && !isset($logs['error'])) { ?>
                <?php foreach ($logs as $log) { ?>
                    <div class="activity-item">
                        <div>
                            <span class="activity-action">
                                <?php echo ucfirst($log['action']); ?>
                            </span>
                            <?php if ($log['details']) { ?>
                                <span class="activity-time"><?php echo htmlspecialchars($log['details']); ?></span>
                            <?php } ?>
                        </div>
                        <div class="activity-time">
                            <?php echo date('d.m.Y H:i', strtotime($log['created_at'])); ?>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>История активности пуста</p>
            <?php } ?>
        </div>

        <div class="button-group">
            <?php if (isAdmin()) { ?>
                <a href="admin.php" class="btn btn-secondary">📊 Админ-панель</a>
            <?php } ?>
            <button class="btn btn-secondary" onclick="editProfile()">✏️ Редактировать</button>
            <button class="btn btn-danger" onclick="logout()">🚪 Выход</button>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 DigitalHub. Все права защищены.</p>
        </div>
    </footer>

    <script>
        function logout() {
            if (confirm('Вы уверены, что хотите выйти?')) {
                fetch('logout_api.php', { 
                    method: 'POST',
                    headers: {
                        'Cache-Control': 'no-cache'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        // Очищаем локальное хранилище
                        localStorage.clear();
                        sessionStorage.clear();
                        
                        // Перенаправляем на страницу входа с параметром для избежания кеша
                        window.location.href = 'login.php?logout=1&t=' + Date.now();
                    })
                    .catch(error => {
                        console.error('Ошибка при выходе:', error);
                        window.location.href = 'login.php?logout=1&t=' + Date.now();
                    });
            }
        }

        function editProfile() {
            alert('Функция редактирования профиля будет доступна позже');
        }
    </script>
</body>
</html>
