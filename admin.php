<?php
// Начинаем сессию ПЕРЕД любым выводом
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'auth.php';

// Проверяем, админ ли пользователь
if (!isUserLoggedIn()) {
    header('Location: login.php');
    exit;
}

if (!isAdmin()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель - DigitalHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">DigitalHub - АДМИН</div>
            <ul class="nav-links">
                <li><a href="index.php">На сайт</a></li>
                <li><a href="admin.php" class="active">Админ</a></li>
                <?php
                    if (isUserLoggedIn()) {
                        $user = getCurrentUser();
                        echo '<li><a href="profile.php">👤 ' . htmlspecialchars($user['name']) . '</a></li>';
                    }
                ?>
            </ul>
        </div>
    </nav>

    <main class="container">
        <section class="admin-section">
            <h1>Админ Панель</h1>

            <div class="admin-nav">
                <ul>
                    <li><a href="#" onclick="showTab('dashboard')" id="tab-dashboard" class="active">Панель</a></li>
                    <li><a href="#" onclick="showTab('messages')" id="tab-messages">Сообщения</a></li>
                    <li><a href="#" onclick="showTab('users')" id="tab-users">Пользователи</a></li>
                </ul>
            </div>

            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content active">
                <h2>Обзор</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Всего пользователей</h3>
                        <div class="number" id="users-count">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Новых сообщений</h3>
                        <div class="number" id="messages-count">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Всего сообщений</h3>
                        <div class="number" id="messages-total">0</div>
                    </div>
                </div>
            </div>

            <!-- Messages Tab -->
            <div id="messages" class="tab-content" style="display:none;">
                <h2>Управление Сообщениями</h2>
                <table class="admin-table" id="messages-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Тема</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody id="messages-tbody">
                    </tbody>
                </table>
            </div>

            <!-- Users Tab -->
            <div id="users" class="tab-content" style="display:none;">
                <h2>Управление Пользователями</h2>
                <table class="admin-table" id="users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Телефон</th>
                            <th>Дата создания</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody id="users-tbody">
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Message Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeMessageModal()">&times;</span>
            <h2>Сообщение</h2>
            <div id="modal-body"></div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 DigitalHub. Все права защищены.</p>
        </div>
    </footer>

    <script>
        function showTab(tabName) {
            // Скрыть все табы
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.style.display = 'none');

            // Показать нужный таб
            document.getElementById(tabName).style.display = 'block';

            // Обновить активную кнопку
            const buttons = document.querySelectorAll('.admin-nav a');
            buttons.forEach(btn => btn.classList.remove('active'));
            document.getElementById('tab-' + tabName).classList.add('active');

            // Загрузить данные
            if (tabName === 'messages') {
                loadMessages();
            } else if (tabName === 'users') {
                loadUsers();
            } else if (tabName === 'dashboard') {
                loadDashboard();
            }
        }

        function loadDashboard() {
            fetch('api_users.php?action=get_all')
                .then(r => r.json())
                .then(data => {
                    document.getElementById('users-count').textContent = data.data.length;
                });

            fetch('api_messages.php?action=get_all&status=new')
                .then(r => r.json())
                .then(data => {
                    document.getElementById('messages-count').textContent = data.data.length;
                });

            fetch('api_messages.php?action=get_all')
                .then(r => r.json())
                .then(data => {
                    document.getElementById('messages-total').textContent = data.data.length;
                });
        }

        function loadMessages() {
            fetch('api_messages.php?action=get_all')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('messages-tbody');
                    tbody.innerHTML = '';

                    data.data.forEach(msg => {
                        const row = `
                            <tr>
                                <td>${msg.id}</td>
                                <td>${msg.name}</td>
                                <td>${msg.email}</td>
                                <td>${msg.subject}</td>
                                <td><span class="status-badge status-${msg.status}">${msg.status}</span></td>
                                <td>${msg.created_at}</td>
                                <td>
                                    <button class="action-btn btn-view" onclick="viewMessage(${msg.id})">Просмотр</button>
                                    <button class="action-btn btn-delete" onclick="deleteMessage(${msg.id})">Удалить</button>
                                </td>
                            </tr>
                        `;
                        tbody.innerHTML += row;
                    });
                });
        }

        function loadUsers() {
            fetch('api_users.php?action=get_all')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('users-tbody');
                    tbody.innerHTML = '';

                    data.data.forEach(user => {
                        const row = `
                            <tr>
                                <td>${user.id}</td>
                                <td>${user.name}</td>
                                <td>${user.email}</td>
                                <td>${user.phone || '-'}</td>
                                <td>${user.created_at}</td>
                                <td>
                                    <button class="action-btn btn-delete" onclick="deleteUser(${user.id})">Удалить</button>
                                </td>
                            </tr>
                        `;
                        tbody.innerHTML += row;
                    });
                });
        }

        function viewMessage(id) {
            fetch('api_messages.php?action=get&id=' + id)
                .then(r => r.json())
                .then(data => {
                    const msg = data.data;
                    const modal = document.getElementById('messageModal');
                    const body = document.getElementById('modal-body');

                    body.innerHTML = `
                        <p><strong>От:</strong> ${msg.name} (${msg.email})</p>
                        <p><strong>Тема:</strong> ${msg.subject}</p>
                        <p><strong>Дата:</strong> ${msg.created_at}</p>
                        <p><strong>Статус:</strong> <span class="status-badge status-${msg.status}">${msg.status}</span></p>
                        <hr>
                        <p><strong>Сообщение:</strong></p>
                        <p>${msg.message}</p>
                    `;

                    modal.classList.add('active');

                    // Отметить как прочитано
                    if (msg.status === 'new') {
                        fetch('api_messages.php?action=update_status&id=' + id, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ status: 'read' })
                        }).then(() => loadMessages());
                    }
                });
        }

        function closeMessageModal() {
            document.getElementById('messageModal').classList.remove('active');
        }

        function deleteMessage(id) {
            if (confirm('Вы уверены?')) {
                fetch('api_messages.php?action=delete&id=' + id, { method: 'DELETE' })
                    .then(() => loadMessages());
            }
        }

        function deleteUser(id) {
            if (confirm('Вы уверены?')) {
                fetch('api_users.php?action=delete&id=' + id, { method: 'DELETE' })
                    .then(() => loadUsers());
            }
        }

        // Загрузить при открытии страницы
        loadDashboard();
    </script>
</body>
</html>
