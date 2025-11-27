<?php
// Скрипт для инициализации БД
include 'config.php';

function initDatabase() {
    global $conn;
    
    // SQL для создания таблиц
    $tables = [
        // Таблица пользователей
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(20),
            role ENUM('user', 'admin', 'moderator') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        
        // Таблица сообщений с контактной формы
        "CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            subject VARCHAR(200) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('new', 'read', 'archived') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        
        // Таблица постов/статей
        "CREATE TABLE IF NOT EXISTS posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            content LONGTEXT NOT NULL,
            slug VARCHAR(255) UNIQUE,
            status ENUM('draft', 'published') DEFAULT 'draft',
            views INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        
        // Таблица комментариев
        "CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            post_id INT NOT NULL,
            user_id INT,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100),
            content TEXT NOT NULL,
            status ENUM('pending', 'approved', 'spam') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        
        // Таблица логов
        "CREATE TABLE IF NOT EXISTS logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            action VARCHAR(100) NOT NULL,
            user_id INT,
            details TEXT,
            ip_address VARCHAR(45),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        
        // Таблица отзывов
        "CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            project VARCHAR(255) NOT NULL,
            rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
            review TEXT NOT NULL,
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        
        // Таблица услуг
        "CREATE TABLE IF NOT EXISTS services (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT NOT NULL,
            icon VARCHAR(10),
            price_from INT,
            features LONGTEXT,
            order_num INT DEFAULT 0,
            active BOOLEAN DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
        
        // Таблица портфолио/проектов
        "CREATE TABLE IF NOT EXISTS portfolio_projects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT NOT NULL,
            category VARCHAR(100) NOT NULL,
            technologies VARCHAR(255),
            image_url VARCHAR(255),
            completed_date DATE,
            order_num INT DEFAULT 0,
            active BOOLEAN DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
    ];
    
    $results = [];
    
    foreach ($tables as $sql) {
        if ($conn->query($sql) === TRUE) {
            $results[] = ['status' => 'success', 'message' => 'Таблица создана или уже существует'];
        } else {
            $results[] = ['status' => 'error', 'message' => $conn->error];
        }
    }
    
    // Добавляем тестовые данные если таблица пуста
    $userCheck = getResults("SELECT COUNT(*) as count FROM users");
    if ($userCheck[0]['count'] == 0) {
        insert(
            "INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)",
            ['Администратор', 'admin@example.com', password_hash('admin123', PASSWORD_BCRYPT), '+7 (999) 999-99-99', 'admin']
        );
        
        insert(
            "INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)",
            ['Тестовый пользователь', 'user@example.com', password_hash('user123', PASSWORD_BCRYPT), '+7 (888) 888-88-88', 'user']
        );
        
        $results[] = ['status' => 'success', 'message' => 'Тестовые пользователи добавлены'];
    }
    
    // Добавляем услуги если таблица пуста
    $servicesCheck = getResults("SELECT COUNT(*) as count FROM services");
    if ($servicesCheck[0]['count'] == 0) {
        insert(
            "INSERT INTO services (title, description, icon, price_from, order_num) VALUES (?, ?, ?, ?, ?)",
            ['Веб-разработка', 'Создание современных веб-приложений на PHP, JavaScript и других технологиях', '💻', 150000, 1]
        );
        insert(
            "INSERT INTO services (title, description, icon, price_from, order_num) VALUES (?, ?, ?, ?, ?)",
            ['UX/UI Дизайн', 'Разработка красивых и интуитивных интерфейсов', '🎨', 100000, 2]
        );
        insert(
            "INSERT INTO services (title, description, icon, price_from, order_num) VALUES (?, ?, ?, ?, ?)",
            ['Мобильная разработка', 'Создание нативных и кроссплатформенных мобильных приложений', '📱', 200000, 3]
        );
        insert(
            "INSERT INTO services (title, description, icon, price_from, order_num) VALUES (?, ?, ?, ?, ?)",
            ['SEO Оптимизация', 'Продвижение вашего сайта в поисковых системах', '🔍', 50000, 4]
        );
        insert(
            "INSERT INTO services (title, description, icon, price_from, order_num) VALUES (?, ?, ?, ?, ?)",
            ['Консультирование', 'Экспертная консультация по цифровой трансформации', '⚙️', 75000, 5]
        );
        insert(
            "INSERT INTO services (title, description, icon, price_from, order_num) VALUES (?, ?, ?, ?, ?)",
            ['Безопасность и поддержка', 'Постоянная техническая поддержка и оптимизация', '🛡️', 30000, 6]
        );
        
        $results[] = ['status' => 'success', 'message' => 'Тестовые услуги добавлены'];
    }
    
    // Добавляем портфолио если таблица пуста
    $portfolioCheck = getResults("SELECT COUNT(*) as count FROM portfolio_projects");
    if ($portfolioCheck[0]['count'] == 0) {
        insert(
            "INSERT INTO portfolio_projects (title, description, category, technologies, completed_date, order_num) VALUES (?, ?, ?, ?, ?, ?)",
            ['E-commerce Платформа для одежды', 'Полнофункциональный интернет-магазин с системой управления товарами', 'Веб-разработка', 'PHP, MySQL, JavaScript', '2024-06-15', 1]
        );
        insert(
            "INSERT INTO portfolio_projects (title, description, category, technologies, completed_date, order_num) VALUES (?, ?, ?, ?, ?, ?)",
            ['Мобильное приложение для доставки', 'iOS и Android приложение с системой отслеживания', 'Мобильная разработка', 'React Native, Firebase', '2023-12-01', 2]
        );
        insert(
            "INSERT INTO portfolio_projects (title, description, category, technologies, completed_date, order_num) VALUES (?, ?, ?, ?, ?, ?)",
            ['Брендинг и дизайн для стартапа', 'Разработка полного стиля бренда финтех-стартапа', 'UX/UI Дизайн', 'Figma, Adobe XD', '2024-03-20', 3]
        );
        insert(
            "INSERT INTO portfolio_projects (title, description, category, technologies, completed_date, order_num) VALUES (?, ?, ?, ?, ?, ?)",
            ['Корпоративный портал для компании', 'Внутренний портал сотрудников с управлением документами', 'Веб-разработка', 'PHP, PostgreSQL, Vue.js', '2023-09-10', 4]
        );
        insert(
            "INSERT INTO portfolio_projects (title, description, category, technologies, completed_date, order_num) VALUES (?, ?, ?, ?, ?, ?)",
            ['Платформа онлайн-обучения', 'Платформа для проведения онлайн-курсов с сертификатами', 'Веб-разработка', 'Laravel, React, Stripe', '2024-01-30', 5]
        );
        insert(
            "INSERT INTO portfolio_projects (title, description, category, technologies, completed_date, order_num) VALUES (?, ?, ?, ?, ?, ?)",
            ['Система аналитики для маркетинга', 'Система анализа маркетинговых кампаний с графиками и отчетами', 'Веб-разработка', 'PHP, MongoDB, Chart.js', '2023-11-15', 6]
        );
        
        $results[] = ['status' => 'success', 'message' => 'Тестовые проекты портфолио добавлены'];
    }
    
    // Добавляем примеры отзывов если таблица пуста
    $reviewsCheck = getResults("SELECT COUNT(*) as count FROM reviews");
    if ($reviewsCheck[0]['count'] == 0) {
        // Получаем ID пользователя для примера
        $user = getOne("SELECT id FROM users WHERE email = ?", ['user@example.com']);
        if ($user) {
            insert(
                "INSERT INTO reviews (user_id, project, rating, review, status) VALUES (?, ?, ?, ?, ?)",
                [$user['id'], 'E-commerce платформа', 5, 'Отличная работа! Команда DigitalHub создала для нас превосходный интернет-магазин. Были внимательны к деталям и быстро реагировали на пожелания. Рекомендуем!', 'approved']
            );
            insert(
                "INSERT INTO reviews (user_id, project, rating, review, status) VALUES (?, ?, ?, ?, ?)",
                [$user['id'], 'Мобильное приложение', 4, 'Компания провела хороший аудит нашего проекта и предложила подходящие решения. Разработка заняла ожидаемое время. Доволен результатом.', 'approved']
            );
            insert(
                "INSERT INTO reviews (user_id, project, rating, review, status) VALUES (?, ?, ?, ?, ?)",
                [$user['id'], 'Консультирование', 5, 'Получили качественную консультацию по цифровой трансформации. Эксперты дали четкую дорожную карту. Очень помогло в развитии бизнеса!', 'approved']
            );
            
            $results[] = ['status' => 'success', 'message' => 'Примеры отзывов добавлены'];
        }
    }
    
    return $results;
}

// Если вызвано напрямую
if (php_sapi_name() === 'cli' || !empty($_GET['init'])) {
    $init_results = initDatabase();
    echo json_encode($init_results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} else {
    // При включении как библиотека просто определяем функцию
    return true;
}
?>
