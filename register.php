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
    <title>Регистрация - Простой PHP Сайт</title>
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
                <h1>📝 Регистрация</h1>
                <p>Создайте новый аккаунт</p>
            </div>

            <div class="success-message" id="successMsg"></div>

            <form id="registerForm" method="POST">
                <div class="form-group">
                    <label for="name">Ваше имя <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required>
                    <span class="error-message">Пожалуйста, введите имя</span>
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required>
                    <span class="error-message">Пожалуйста, введите корректный email</span>
                </div>

                <div class="form-group">
                    <label for="phone">Телефон (опционально)</label>
                    <input type="tel" id="phone" name="phone" placeholder="+7 (XXX) XXX-XX-XX">
                </div>

                <div class="form-group">
                    <label for="password">Пароль <span class="required">*</span></label>
                    <input type="password" id="password" name="password" required minlength="6">
                    <span class="error-message">Пароль должен быть не менее 6 символов</span>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Подтвердите пароль <span class="required">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <span class="error-message">Пароли не совпадают</span>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-submit">Зарегистрироваться</button>
                </div>
            </form>

            <div class="auth-footer">
                <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 MyPHPSite. Все права защищены.</p>
        </div>
    </footer>

    <script>
        const form = document.getElementById('registerForm');
        const successMsg = document.getElementById('successMsg');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            // Валидация на клиенте
            let valid = true;

            if (!name) {
                document.getElementById('name').parentElement.classList.add('error');
                valid = false;
            } else {
                document.getElementById('name').parentElement.classList.remove('error');
            }

            if (!email || !email.includes('@')) {
                document.getElementById('email').parentElement.classList.add('error');
                valid = false;
            } else {
                document.getElementById('email').parentElement.classList.remove('error');
            }

            if (password.length < 6) {
                document.getElementById('password').parentElement.classList.add('error');
                valid = false;
            } else {
                document.getElementById('password').parentElement.classList.remove('error');
            }

            if (password !== confirmPassword) {
                document.getElementById('confirm_password').parentElement.classList.add('error');
                valid = false;
            } else {
                document.getElementById('confirm_password').parentElement.classList.remove('error');
            }

            if (!valid) return;

            // Отправляем на сервер
            try {
                const response = await fetch('register_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        name,
                        email,
                        phone,
                        password
                    })
                });

                const data = await response.json();

                if (data.success) {
                    successMsg.textContent = '✓ ' + data.message;
                    successMsg.classList.add('show');
                    form.reset();

                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                } else {
                    successMsg.textContent = '✗ ' + data.message;
                    successMsg.classList.add('show');
                }
            } catch (error) {
                console.error('Error:', error);
                successMsg.textContent = '✗ Ошибка при регистрации';
                successMsg.classList.add('show');
            }
        });
    </script>
</body>
</html>
