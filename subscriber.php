<?php
/**
 * Панель подписчика
 * Доступна только пользователям с ролью subscriber
 */

require_once 'auth.php';

// Проверяем авторизацию и права доступа
if (!isLoggedIn() || $_SESSION['role'] !== 'subscriber') {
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
    <title>Панель подписчика - Illuminos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .subscriber-main {
            position: relative;
            width: 1440px;
            margin-top: 150px;
            background-color: #000;
            padding: 0px 94px;
            box-sizing: border-box;
            min-height: 100vh;
        }
        
        .subscriber-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 60px;
            padding-top: 60px;
        }
        
        .subscriber-title {
            font-size: 2.5rem;
            color: white;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .subscriber-subtitle {
            color: #cccccc;
            font-size: 1.1rem;
            font-weight: 200;
        }
        
        .logout-btn {
            background: #ff4757;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s;
            border: none;
            font-size: 1rem;
            font-family: 'mr_ApexMk3', sans-serif;
        }
        
        .logout-btn:hover {
            background: #ff3742;
            color: white;
        }
        
        .premium-badge {
            background: linear-gradient(135deg, #991B5D, #ff6b9d);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: 15px;
        }
        
        .benefits-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }
        
        .benefit-card {
            background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #333;
            box-shadow: 0 4px 15px rgba(153, 27, 93, 0.2);
            text-align: center;
        }
        
        .benefit-icon {
            font-size: 3rem;
            color: #991B5D;
            margin-bottom: 20px;
        }
        
        .benefit-title {
            font-size: 1.5rem;
            color: white;
            font-weight: 500;
            margin-bottom: 15px;
        }
        
        .benefit-description {
            color: #cccccc;
            font-size: 1rem;
            font-weight: 200;
            line-height: 1.5;
        }
        
        .subscription-info {
            background: #1a1a1a;
            padding: 40px;
            border-radius: 12px;
            border: 1px solid #333;
            margin-bottom: 60px;
        }
        
        .info-title {
            font-size: 2rem;
            color: white;
            font-weight: 500;
            margin-bottom: 30px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .info-label {
            color: #991B5D;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .info-value {
            color: white;
            font-size: 1.2rem;
            font-weight: 200;
        }
        
        .exclusive-content {
            background: #1a1a1a;
            padding: 40px;
            border-radius: 12px;
            border: 1px solid #333;
            margin-bottom: 60px;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .content-item {
            background: #2a2a2a;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            transition: transform 0.3s;
        }
        
        .content-item:hover {
            transform: translateY(-5px);
        }
        
        .content-poster {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        
        .content-title {
            color: white;
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .content-year {
            color: #991B5D;
            font-size: 0.9rem;
            font-weight: 200;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .action-btn {
            background: #991B5D;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            font-family: 'mr_ApexMk3', sans-serif;
            font-weight: 200;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .action-btn:hover {
            background: #7a164a;
            color: white;
        }
        
        .action-btn.secondary {
            background: transparent;
            border: 1px solid #991B5D;
        }
        
        .action-btn.secondary:hover {
            background: #991B5D;
        }
    </style>
</head>
<body>
    <!-- Шапка -->
    <header class="container-fluid px-0">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">
                    <img src="img/Ресурс 1.png" alt="Логотип" class="logo-small">
                </a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="nav-items-container">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Главная</a>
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
                            <li class="nav-item">
                                <a class="nav-link active" href="subscriber.php">Подписка</a>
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
    <main class="subscriber-main">
        <div class="subscriber-header">
            <div>
                <h1 class="subscriber-title">Премиум подписка</h1>
                <p class="subscriber-subtitle">
                    Добро пожаловать, <?php echo htmlspecialchars($user['username']); ?>! 
                    <span class="premium-badge">
                        <i class="bi bi-star-fill"></i> PREMIUM
                    </span>
                </p>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i> Выйти
            </a>
        </div>

        <!-- Преимущества подписки -->
        <div class="benefits-container">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="bi bi-play-circle"></i>
                </div>
                <h3 class="benefit-title">Безлимитный доступ</h3>
                <p class="benefit-description">Смотрите все фильмы и сериалы без ограничений и рекламы</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="bi bi-4k"></i>
                </div>
                <h3 class="benefit-title">Качество 4K</h3>
                <p class="benefit-description">Наслаждайтесь контентом в максимальном качестве с поддержкой HDR</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="bi bi-download"></i>
                </div>
                <h3 class="benefit-title">Скачивание</h3>
                <p class="benefit-description">Скачивайте контент для просмотра офлайн в любое время</p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="bi bi-devices"></i>
                </div>
                <h3 class="benefit-title">Мультиустройства</h3>
                <p class="benefit-description">Смотрите одновременно на 4 устройствах в разных местах</p>
            </div>
        </div>

        <!-- Информация о подписке -->
        <div class="subscription-info">
            <h2 class="info-title">Информация о вашей подписке</h2>
            
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Тип подписки</span>
                    <span class="info-value">Премиум</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Дата начала</span>
                    <span class="info-value"><?php echo date('d.m.Y'); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Следующее списание</span>
                    <span class="info-value"><?php echo date('d.m.Y', strtotime('+1 month')); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Стоимость</span>
                    <span class="info-value">499 ₽/месяц</span>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="pay.php" class="action-btn">
                    <i class="bi bi-arrow-clockwise"></i> Продлить подписку
                </a>
                <button class="action-btn secondary">
                    <i class="bi bi-download"></i> Скачать приложение
                </button>
                <button class="action-btn secondary">
                    <i class="bi bi-gift"></i> Подарить подписку
                </button>
            </div>
        </div>

        <!-- Эксклюзивный контент -->
        <div class="exclusive-content">
            <h2 class="info-title">Эксклюзивный контент для подписчиков</h2>
            
            <div class="content-grid">
                <div class="content-item">
                    <img src="img/image 6 (1).png" alt="F1" class="content-poster">
                    <h4 class="content-title">F1</h4>
                    <p class="content-year">2025</p>
                </div>
                
                <div class="content-item">
                    <img src="img/image 7 (1).png" alt="Лило и Стич" class="content-poster">
                    <h4 class="content-title">Лило и Стич</h4>
                    <p class="content-year">2025</p>
                </div>
                
                <div class="content-item">
                    <img src="img/image 8 (2).png" alt="Мастер" class="content-poster">
                    <h4 class="content-title">Мастер</h4>
                    <p class="content-year">2025</p>
                </div>
                
                <div class="content-item">
                    <img src="img/image 9.png" alt="Торнадо" class="content-poster">
                    <h4 class="content-title">Торнадо</h4>
                    <p class="content-year">2025</p>
                </div>
                
                <div class="content-item">
                    <img src="img/image 12.png" alt="Балерина" class="content-poster">
                    <h4 class="content-title">Балерина</h4>
                    <p class="content-year">2025</p>
                </div>
                
                <div class="content-item">
                    <img src="img/image 8 (8).png" alt="Экзорцист 2" class="content-poster">
                    <h4 class="content-title">Экзорцист 2</h4>
                    <p class="content-year">2025</p>
                </div>
            </div>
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
                    <li><a href="subscriber.php">Подписка</a></li>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Инициализация поиска
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('searchForm');
            const searchInput = document.getElementById('searchInput');
            
            if (searchForm && searchInput) {
                searchForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const searchTerm = searchInput.value.trim().toLowerCase();
                    if (searchTerm) {
                        alert('Поиск контента для подписчиков: ' + searchTerm);
                        // Здесь можно добавить логику поиска эксклюзивного контента
                    }
                });
            }
        });
    </script>
</body>
</html>