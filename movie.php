<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Фильмы</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="assets/css/style3.css"> 
</head>
<body>
    <section class="banner" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 1)), url('img/брр (10).png') center/cover;">
        <h1 class="banner-title">тело джениффер</h1>
        <p class="banner-description">
            Захолустный американский городок замер от ужаса — в<br>чирлидершу Дженнифер вселился демон, и теперь школьница<br> убивает парней. Ее лучшая подруга должна найти способ<br> остановить девушку.
        </p>
        
        <!-- блок с рейтингом и годом -->
        <div class="rating-info">
            <div class="rating">8.4</div>
        </div>
        
        <!--  блок с жанрами -->
        <div class="genre-info">
            <div class="genre">ужасы</div>
            <div class="age-restriction">18+</div>
        </div>
        
        <div class="banner-buttons">
            <button class="watch-btn">Смотреть</button>
        </div>
    </div>
</section>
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
                                <a class="nav-link" href="index.php">Главная</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="series.php">Сериалы</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="#">Фильмы</a>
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
    <!-- Основное содержимое страницы -->
    <main class="main-content">
        <!-- Сезоны -->
        <div class="container-fluid seasons-section">
            <div class="row custom-grid align-items-center">
                <div class="col-auto">
        <!-- Актеры и режиссеры -->
        <div class="container-fluid crew-section">
            <div class="crew-title">актеры и режиссеры</div>
            <div class="crew-container">
                <!-- Первый член команды -->
                <div class="crew-member">
                    <div class="crew-avatar">
                        <img src="img/брр (9).png" alt="Хван Дон Хен">
                    </div>
                    <div class="crew-info">
                        <div class="crew-name">карин кусама</div>
                        <div class="crew-role">режиссер</div>
                    </div>
                </div>
                
                <!-- Второй член команды -->
                <div class="crew-member">
                    <div class="crew-avatar">
                        <img src="img/брр (8).png" alt="Пак Со Джун">
                    </div>
                    <div class="crew-info">
                        <div class="crew-name">меган фокс</div>
                        <div class="crew-role">актер</div>
                    </div>
                </div>
                
                <!-- Третий член команды -->
                <div class="crew-member">
                    <div class="crew-avatar">
                        <img src="img/брр (7).png" alt="Ким Джи Вон">
                    </div>
                    <div class="crew-info">
                        <div class="crew-name">аманда сайфред</div>
                        <div class="crew-role">актер</div>
                    </div>
                </div>
                 <!-- Стрелка -->
                <div class="crew-arrow">
                    <svg viewBox="0 0 60 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 12H50" stroke="#3A0A22" stroke-width="2" stroke-linecap="round"/>
                        <path d="M50 12L40 6M50 12L40 18" stroke="#3A0A22" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="container-fluid crew-section">
            <div class="crew-title">трейлер</div>
            <div class="trailer-container" id="trailerContainer">
                <!-- Превью-изображение -->
                <img src="img/брр (6).png" alt="Превью трейлера" class="trailer-preview">
        
                <!-- Кнопка воспроизведения -->
                <div class="play-button"></div>
                
                <!-- Видео-плеер -->
                <video class="video-player" controls>
                    <source src="assets/LFvCIAAAAAA.mp4" type="video/mp4">
                    Ваш браузер не поддерживает видео.
                </video>
            </div>
        </div>
        
        <!-- Похожие фильмы -->
        <div class="container-fluid crew-section">
            <div class="crew-title">Похожие фильмы</div>
            <div class="crew-container">
                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="img/брр (5).png" alt="Поезд в пусан" class="movie-poster">
                        <h3 class="movie-title">в западне</h3>
                        <p class="movie-info">2025, Ужасы</p>
                    </div>
                </div>
                
                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="img/брр (4).png" alt="Олдбой" class="movie-poster">
                        <h3 class="movie-title">дрянные девчонки</h3>
                        <p class="movie-info">2004, комедия</p>
                    </div>
                </div>
                
                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="img/брр (3).png" alt="Мышь" class="movie-poster">
                        <h3 class="movie-title">тринадцать</h3>
                        <p class="movie-info">2003, Драма</p>
                    </div>
                </div>

                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="img/брр (2).png" alt="Не слышу зла" class="movie-poster">
                        <h3 class="movie-title">телекинез</h3>
                        <p class="movie-info">2013, ужасы</p>
                    </div>
                </div>
            </div>
        </div>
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
            </ul>
        </nav>
         <!-- Иконки соцсетей справа -->
               <!-- Подключение Bootstrap Icons (добавьте в head) -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    </div>
     <!-- Бледно-розовая полоска -->
    <div class="footer-divider"></div>
    
    <!-- Копирайт -->
    <div class="copyright">
        @2025 illuminos. Все права защищены
    </div>
</footer>
    <!-- Bootstrap JS -->
    <script src="script.js"></script>
    </main>
    <!-- Bootstrap JS -->
    <script src="script.js"></script>
</body>
</html>