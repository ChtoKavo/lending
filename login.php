<?php
// Начинаем сессию ПЕРЕД любым выводом
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';

// Если уже залогинен - перенаправляем на профиль
if (isUserLoggedIn()) {
    header('Location: profile.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">MyPHPSite</div>
            <ul class="nav-links">
                <li><a href="index.php">Главная</a></li>
                <li><a href="about.php">О нас</a></li>
                <li><a href="contact.php">Контакты</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h1>🔐 Вход</h1>
                <p>Войдите в ваш аккаунт</p>
            </div>

            <div class="demo-accounts">
                <h3>📋 Тестовые учётные данные:</h3>
                <div class="demo-account"><strong>Админ:</strong> admin@example.com / admin123</div>
                <div class="demo-account"><strong>Пользователь:</strong> user@example.com / user123</div>
            </div>

            <div class="error-message" id="errorMsg"></div>
            <div class="success-message" id="successMsg"></div>

            <form id="loginForm" method="POST">
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Пароль <span class="required">*</span></label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Запомнить меня</label>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-submit">Войти</button>
                </div>
            </form>

            <div class="auth-footer">
                <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 MyPHPSite. Все права защищены.</p>
        </div>
    </footer>

    <script>
        // Очищаем кеш браузера при загрузке страницы входа
        if (!window.location.search.includes('logout=1')) {
            // Скрываем сообщение об успешном выходе
            localStorage.removeItem('user_logout_time');
        }

        const form = document.getElementById('loginForm');
        const errorMsg = document.getElementById('errorMsg');
        const successMsg = document.getElementById('successMsg');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const remember = document.getElementById('remember').checked;

            try {
                const response = await fetch('login_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Cache-Control': 'no-cache'
                    },
                    body: JSON.stringify({
                        email,
                        password,
                        remember
                    })
                });

                const data = await response.json();

                if (data.success) {
                    successMsg.textContent = '✓ ' + data.message;
                    successMsg.classList.add('show');
                    errorMsg.classList.remove('show');

                    // Запомним успешный вход
                    localStorage.setItem('user_login_time', Date.now());

                    setTimeout(() => {
                        // Перенаправляем на профиль с параметром для избежания кеша
                        window.location.href = 'profile.php?t=' + Date.now();
                    }, 1500);
                } else {
                    errorMsg.textContent = '✗ ' + data.message;
                    errorMsg.classList.add('show');
                    successMsg.classList.remove('show');
                }
            } catch (error) {
                console.error('Error:', error);
                errorMsg.textContent = '✗ Ошибка при входе';
                errorMsg.classList.add('show');
            }
        });
    </script>
</body>
</html>
