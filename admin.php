<?php
/**
 * Админ-панель
 * Доступна только пользователям с ролью admin
 */

require_once 'auth.php';

// Проверяем авторизацию и права доступа
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Illuminos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <style>
        /* Основные настройки шрифтов */
        @font-face {
            font-family: 'mr_ApexMk3';
            src: url('../fonts/mr_apexmk3_extralight.ttf') format('woff2');
            font-weight: 200;
            font-style: normal;
        }

        @font-face {
            font-family: 'mr_ApexMk3';
            src: url('../fonts/mr_apexmk3_medium.ttf') format('woff2');
            font-weight: 500;
            font-style: normal;
        }
        /* Навигационная панель - расположение как в подвале */
.navbar {
    position: relative;
    z-index: 100;
    background-color: transparent !important;
    padding-top: 60px;
}

.navbar .container-fluid {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 94px;
    box-sizing: border-box;
}

.navbar-collapse {
    flex-grow: 0;
}

.nav-items-container {
    display: flex;
    align-items: center;
    gap: 30px;
}

.navbar-nav {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 30px;
    align-items: center;
}

.navbar-nav .nav-link {
    font-size: 20px;
    font-weight: 200;
    color: white;
    text-decoration: none;
    transition: color 0.3s ease;
    padding: 0;
    background: none;
    border: none;
}

.navbar-nav .nav-link:hover {
    color: #991B5D !important;
}

.navbar-nav .nav-link.active {
    color: #991B5D !important;
}

/* Поле поиска */
.search-box {
    width: 238px;
    height: 49px;
    border: 2px solid #991B5D;
    border-radius: 0;
    background-color: transparent;
    padding-left: 15px;
    font-family: 'mr_ApexMk3', sans-serif;
    color: white;
    font-size: 16px;
}

.search-box::placeholder {
    color: #991B5D;
    opacity: 0.7;
}

.navbar-brand img {
    filter: brightness(0) invert(1);
    height: 50px;
}

.logo-small {
    width: 220px;
    height: 50px;
}
        body {
            font-family: 'mr_ApexMk3', sans-serif;
            background: linear-gradient(135deg, #000000 0%, #1a0a14 50%, #3A0A22 100%);
            color: white;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .admin-main {
            width: 100%;
            max-width: 1440px;
            margin: 150px auto 0;
            padding: 0 94px;
            box-sizing: border-box;
            min-height: calc(100vh - 300px);
            position: relative;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 60px;
            padding-top: 60px;
        }
        
        .admin-title {
            font-size: 2.5rem;
            color: #991B5D;
            font-weight: 500;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .admin-subtitle {
            color: #cccccc;
            font-size: 1.1rem;
            font-weight: 200;
        }
        
        .logout-btn {
            background: #3A0A22;
            color: white;
            padding: 12px 24px;
            border-radius: 0;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid #991B5D;
            font-size: 1rem;
            font-family: 'mr_ApexMk3', sans-serif;
            font-weight: 200;
        }
        
        .logout-btn:hover {
            background: #991B5D;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(153, 27, 93, 0.4);
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .stat-card {
            background: rgba(0, 0, 0, 0.8);
            padding: 30px;
            border-radius: 0;
            text-align: center;
            border: 2px solid #991B5D;
            box-shadow: 0 0 20px 10px rgba(153, 27, 93, 0.2);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 25px 15px rgba(153, 27, 93, 0.3);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 500;
            color: #991B5D;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #cccccc;
            font-size: 1rem;
            font-weight: 200;
        }
        
        .admin-panel {
            background: rgba(0, 0, 0, 0.8);
            padding: 40px;
            border-radius: 0;
            border: 2px solid #991B5D;
            margin-bottom: 60px;
            box-shadow: 0 0 20px 10px rgba(153, 27, 93, 0.2);
        }
        
        .panel-title {
            font-size: 2rem;
            color: #991B5D;
            font-weight: 500;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .admin-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        
        .admin-btn {
            background: #3A0A22;
            color: white;
            border: 2px solid #991B5D;
            padding: 12px 24px;
            border-radius: 0;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'mr_ApexMk3', sans-serif;
            font-weight: 200;
            font-size: 1rem;
        }
        
        .admin-btn:hover {
            background: #991B5D;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(153, 27, 93, 0.4);
        }
        
        .admin-btn.danger {
            background: #3A0A22;
            border-color: #ff4757;
        }
        
        .admin-btn.danger:hover {
            background: #ff4757;
            border-color: #ff4757;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(0, 0, 0, 0.6);
            border-radius: 0;
            overflow: hidden;
            border: 1px solid #991B5D;
        }
        
        .admin-table th,
        .admin-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #991B5D;
            color: white;
            font-weight: 200;
        }
        
        .admin-table th {
            background: rgba(58, 10, 34, 0.8);
            font-weight: 500;
            color: #991B5D;
        }
        
        .admin-table tr:hover {
            background: rgba(153, 27, 93, 0.1);
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
        }
        
        .modal-content {
            background: rgba(0, 0, 0, 0.95);
            margin: 5% auto;
            padding: 30px;
            border: 2px solid #991B5D;
            width: 80%;
            max-width: 600px;
            border-radius: 0;
            position: relative;
            box-shadow: 0 0 30px 15px rgba(153, 27, 93, 0.3);
        }
        
        .modal-close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            font-weight: bold;
            color: #991B5D;
            cursor: pointer;
            background: none;
            border: none;
            transition: color 0.3s ease;
        }

        .modal-close:hover {
            color: white;
        }
        
        .modal-title {
            color: #991B5D;
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .admin-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            color: white;
            margin-bottom: 8px;
            font-weight: 200;
        }
        
        .form-group input,
        .form-group textarea {
            padding: 12px;
            border: 2px solid #991B5D;
            border-radius: 0;
            background: transparent;
            color: white;
            font-family: 'mr_ApexMk3', sans-serif;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(153, 27, 93, 0.5);
            border-color: #991B5D;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: rgba(153, 27, 93, 0.7);
        }

        /* Навигационная панель */
        .navbar {
            position: relative;
            z-index: 100;
            background-color: transparent !important;
            padding-top: 60px;
        }

        .navbar-nav .nav-link,
        .search-box {
            font-size: 20px;
            font-weight: 200;
            color: white;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link {
            margin-right: 30px;
        }

        .navbar-nav .nav-link:hover {
            color: #991B5D !important;
        }

        .navbar-nav .nav-link.active {
            color: #991B5D !important;
        }

        /* Поле поиска */
        .search-box {
            width: 238px;
            height: 49px;
            border: 2px solid #991B5D;
            border-radius: 0;
            margin-left: 20px;
            background-color: transparent;
            padding-left: 15px;
            font-family: 'mr_ApexMk3', sans-serif;
            color: white;
        }

        .search-box::placeholder {
            color: #991B5D;
            opacity: 0.7;
        }

        .navbar-collapse {
            justify-content: flex-end;
        }

        .nav-items-container {
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            filter: brightness(0) invert(1);
            height: 50px;
        }

        .logo-small {
            width: 220px;
            height: 50px;
        }

        /* Подвал */
        .footer {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 30px 94px 0;
            box-sizing: border-box;
            position: relative;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .footer-nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 30px;
        }

        .footer-nav a {
            color: white;
            text-decoration: none;
            font-family: 'mr_ApexMk3', sans-serif;
            font-weight: 200;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .footer-nav a:hover {
            color: #991B5D;
        }

        .footer-divider {
            width: 100%;
            height: 1px;
            background-color: rgba(153, 27, 93, 0.3);
        }

        .copyright {
            font-family: 'mr_ApexMk3', sans-serif;
            font-weight: 200;
            font-size: 16px;
            color: white;
            text-align: center;
            padding: 30px 0;
        }

        /* Адаптивность */
        @media (max-width: 1200px) {
            .admin-main {
                padding: 0 60px;
            }
            
            .footer {
                padding: 30px 60px 0;
            }
        }

        @media (max-width: 992px) {
            .admin-main {
                padding: 0 40px;
                margin-top: 120px;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .admin-actions {
                justify-content: center;
            }
            
            .footer {
                padding: 30px 40px 0;
            }
            
            .footer-container {
                flex-direction: column;
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .admin-main {
                padding: 0 20px;
                margin-top: 100px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .admin-panel {
                padding: 20px;
            }
            
            .footer {
                padding: 30px 20px 0;
            }
            
            .footer-nav ul {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    
    <!-- Шапка -->
    <header class="container-fluid px-0">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="img/Ресурс 1.png" alt="Логотип" class="logo-small">
                </a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="nav-items-container">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link active" href="#">Главная</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="series.php">Сериалы</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="movie.php">Фильмы</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="account.php">Профиль</a>
                            </li>
                        </ul>
                           <form class="d-flex" id="searchForm">
                            <input class="form-control search-box" 
                                type="search" 
                                placeholder="Поиск" 
                                aria-label="Search" 
                                id="searchInput">
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Основной контент -->
    <main class="admin-main">
        <div class="admin-header">
            <div>
                <h1 class="admin-title">Админ-панель</h1>
                <p class="admin-subtitle">Добро пожаловать, <?php echo htmlspecialchars($user['username']); ?>!</p>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i> Выйти
            </a>
        </div>

        <!-- Статистика -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number">1,247</div>
                <div class="stat-label">Пользователей</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">356</div>
                <div class="stat-label">Фильмов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">89</div>
                <div class="stat-label">Сериалов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">5,892</div>
                <div class="stat-label">Просмотров</div>
            </div>
        </div>

        <!-- Панель управления -->
        <div class="admin-panel">
            <h2 class="panel-title">Управление контентом</h2>
            
            <div class="admin-actions">
                <button class="admin-btn" onclick="openModal('addMovieModal')">Добавить фильм</button>
                <button class="admin-btn" onclick="openModal('addSeriesModal')">Добавить сериал</button>
                <button class="admin-btn" onclick="openModal('manageUsersModal')">Управление пользователями</button>
                <button class="admin-btn" onclick="openModal('statsModal')">Статистика</button>
                <button class="admin-btn danger" onclick="openModal('systemModal')">Системные настройки</button>
            </div>

            <!-- Таблица последних пользователей -->
            <h3 style="color: #991B5D; font-weight: 500; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">Последние пользователи</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя пользователя</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>admin</td>
                        <td>admin@streaming.com</td>
                        <td>Администратор</td>
                        <td>2025-01-01</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>user1</td>
                        <td>user1@example.com</td>
                        <td>Пользователь</td>
                        <td>2025-01-02</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>subscriber1</td>
                        <td>subscriber@example.com</td>
                        <td>Подписчик</td>
                        <td>2025-01-03</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>test_user</td>
                        <td>test@example.com</td>
                        <td>Пользователь</td>
                        <td>2025-01-04</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Подвал -->
    <footer class="footer">
        <div class="footer-container">
            <!-- Логотип -->
            <div class="footer-logo">
                <img src="img/Ресурс 1.png" alt="Логотип" class="logo-small">
            </div>
            
            <!-- Навигационное меню по центру -->
            <nav class="footer-nav">
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="series.php">Сериалы</a></li>
                    <li><a href="movie.php">Фильмы</a></li>
                    <li><a href="account.php">Профиль</a></li>
                    <li><a href="admin.php">Админ-панель</a></li>
                </ul>
            </nav>
        </div>
        <!-- Бледно-розовая полоска -->
        <div class="footer-divider"></div>
        
        <!-- Копирайт -->
        <div class="copyright">
            @2025 illuminos. Все права защищены
        </div>
    </footer>

    <!-- Модальные окна -->
    <div id="addMovieModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal('addMovieModal')">&times;</button>
            <h2 class="modal-title">Добавить фильм</h2>
            <form class="admin-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Название фильма</label>
                        <input type="text" required>
                    </div>
                    <div class="form-group">
                        <label>Год выпуска</label>
                        <input type="number" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Описание</label>
                    <textarea required rows="4"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Жанр</label>
                        <input type="text" required>
                    </div>
                    <div class="form-group">
                        <label>Рейтинг</label>
                        <input type="number" step="0.1" min="0" max="10" required>
                    </div>
                </div>
                <button type="submit" class="admin-btn">Добавить фильм</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Закрытие модального окна при клике вне его
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
        
        // Инициализация поиска
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('searchForm');
            const searchInput = document.getElementById('searchInput');
            
            if (searchForm && searchInput) {
                searchForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const searchTerm = searchInput.value.trim().toLowerCase();
                    if (searchTerm) {
                        alert('Поиск в админ-панели: ' + searchTerm);
                        // Здесь можно добавить логику поиска в админ-панели
                    }
                });
            }
        });
    </script>
</body>
</html>