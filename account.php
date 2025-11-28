<?php
require_once 'auth.php';

// Проверяем авторизацию
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Получаем данные текущего пользователя
$user = getCurrentUser();

// Проверяем подписку для отображения соответствующей информации
$hasSubscription = $user['subscription_type'] !== 'none';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <!-- Метаданные документа -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный аккаунт - <?php echo htmlspecialchars($user['username']); ?></title>
    
    <!-- Подключение Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Подключение пользовательских стилей -->
    <link rel="stylesheet" href="assets/css/style4.css"> 
    <style>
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
        
        .logout-btn:hover {
            background: 0 0 25px 15px rgba(153, 27, 93, 0.3);
            color: white;
        }
        
        .admin-link {
            display: inline-block;
             background: #991B5D;;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
            margin-left: 10px;
             font-size: 1rem;
            font-family: 'mr_ApexMk3', sans-serif;
            transition: background 0.3s;
        }
        
        .admin-link:hover {
            background: #991B5D;
            color: white;
        }
    </style>
</head>
<body>
  <!-- Баннер профиля пользователя -->
  <section class="banner">
    <div class="crew-title">Личный кабинет</div>   
    
    <!-- Блок профиля -->
    <div class="profile-section">
        <!-- Аватар пользователя -->
        <div class="profile-avatar">
            <img src="<?php echo $user['avatar_url'] ?: 'img/image 26.png'; ?>" alt="Аватар">
        </div>
        
        <!-- Информация о пользователе -->
        <div class="profile-info">
            <h2 class="profile-name"><?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?></h2>
            <p class="profile-age"><?php echo ($user['age'] ? $user['age'] . '+' : '18+'); ?></p>
            <p class="profile-role">Роль: <?php echo $user['role']; ?></p>
            <?php if ($user['subscription_type'] !== 'none'): ?>
                <p class="profile-subscription">Подписка: <?php echo $user['subscription_type']; ?></p>
            <?php endif; ?>
            
            <!-- Кнопка выхода -->
            <a href="logout.php" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i> Выйти
            </a>
            
            <!-- Ссылка на админ-панель для администраторов -->
            <?php if ($user['role'] === 'admin'): ?>
                <a href="admin.php" class="admin-link">
                    <i class="bi bi-speedometer2"></i> Админ-панель
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Иконка профиля -->
        <div class="profile-ico">
            <img src="img/image 27.png" alt="Иконка">
        </div>
    </div>
  </section>
   
  <!-- Шапка сайта с навигацией -->
  <header class="container-fluid px-0">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Логотип сайта -->
            <a class="navbar-brand" href="index.php">
                <img src="img/Ресурс 1.png" alt="Логотип" class="logo-small">
            </a>
            
            <!-- Основное меню навигации -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="nav-items-container">
                    <ul class="navbar-nav">
                        <!-- Пункты меню -->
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
                            <a class="nav-link active" href="account.php">Профиль</a>
                        </li>
                        <?php if ($user['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin.php">Админ-панель</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <!-- Форма поиска -->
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
    
  <!-- Основное содержимое страницы -->
  <main class="main-content">
    <!-- Секция истории просмотров -->
    <div class="container-fluid crew-section">
        <div class="crew-title">История просмотра</div> <!-- Заголовок секции -->
        
        <!-- Контейнер с карточками просмотренных фильмов -->
        <div class="crew-container">
            <!-- Карточка фильма 1 -->
            <div class="movie-card">
                <div class="movie-poster-container">
                    <img src="img/image 6 (1).png" alt="F1" class="movie-poster">
                    <h3 class="movie-title">F1</h3>
                    <p class="movie-info">2025 Боевик, Драма</p>
                </div>
            </div>
            
            <!-- Карточка фильма 2 -->
            <div class="movie-card">
                <div class="movie-poster-container">
                    <img src="img/image 7 (1).png" alt="Лило и Стич" class="movie-poster">
                    <h3 class="movie-title">Лило и Стич</h3>
                    <p class="movie-info">2025, Фантастика</p>
                </div>
            </div>
            
            <!-- Карточка фильма 3 -->
            <div class="movie-card">
                <div class="movie-poster-container">
                    <img src="img/image 8 (2).png" alt="Мастер" class="movie-poster">
                    <h3 class="movie-title">Мастер</h3>
                    <p class="movie-info">2025, Боевик</p>
                </div>
            </div>
            
            <!-- Карточка фильма 4 -->
            <div class="movie-card">
                <div class="movie-poster-container">
                    <img src="img/image 9.png" alt="Торнадо" class="movie-poster">
                    <h3 class="movie-title">Торнадо</h3>
                    <p class="movie-info">2025, Боевик</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Промо-секция с подпиской -->
    <div class="promo-section">
        <div class="promo-image-container">
            <!-- Фоновое изображение промо -->
            <img src="img/Rectangle 6.png" alt="Промо" class="promo-image">
            
            <!-- Текст промо-предложения -->
            <div class="promo-text">
                <h2 class="promo-title">Сериалы и фильмы по</br> подписке</h2>
                <p class="promo-subtitle">30 дней бесплатно</p>
            </div> 
            
            <!-- Секция с промокодом -->
            <div class="promo-code-section">
                <h3 class="promo-code-text">ksicass</h3>
                <div class="promo-code-box">
                    <a href="pay.php" class="promo-code">промокод</a>
                </div>
            </div>
        </div>
    </div>
   
   <!-- Секция избранного -->
   <div class="brbrpatapim">
       <div class="crew-title">Избранное</div> <!-- Заголовок секции -->
       
       <!-- Сообщение при отсутствии избранного -->
       <div class="no-favorites" style="display: block;">У вас пока нет избранных</div>
       
       <!-- Контейнер для карточек избранного (заполняется через JS) -->
       <div class="favorites-container"></div>
   </div>
  </main>
  
  <!-- Подвал -->
  <footer class="footer">
    <!-- Бледно-розовая полоска -->
    <div class="footer-divider"></div>
    
    <!-- Копирайт -->
    <div class="copyright">
        @2025 illuminos. Все права защищены
    </div>
  </footer>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>