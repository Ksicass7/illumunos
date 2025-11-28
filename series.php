<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сериалы</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="assets/css/style2.css"> 
</head>
<body>
     <section class="banner">
        <!-- Добавленный элемент для имитации ::after -->
        <div class="banner-overlay-image" 
             style="position: absolute; right: 50px; bottom: 2450px; width: 900px; height: 1000px; background-image: url('img/image 18.png'); background-size: contain; background-repeat: no-repeat; background-position: right bottom; z-index: 1; opacity: 0.8;">
        </div>
    <div class="banner-content-wrapper">
        <img src="img/Group 23.png" alt="Ру" class="banner-poster">
        <p class="banner-description">
            Надеясь выиграть легкие деньги, разорившийся и<br> отчаявшийся ки-хун соглашается принять участие в<br>загадочной игре. Но в первом же раунде игры начинаются<br>непредвиденные ужасы.
        </p>
        
        <!--  блок с рейтингом и годом -->
        <div class="rating-info">
            <div class="rating">9.1</div>
            <div class="year-info">2021, Ojingeo geim (3 сезона)</div>
        </div>
        
        <!-- блок с жанрами -->
        <div class="genre-info">
            <div class="genre">триллер, драма</div>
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
                                <a class="nav-link active" href="#">Сериалы</a>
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
    <!-- Основное содержимое страницы -->
    <main class="main-content">
        <!-- Сезоны -->
        <div class="container-fluid seasons-section">
            <div class="row custom-grid align-items-center">
                <div class="col-auto">
                    <div class="season-1">сезон 1</div>
                </div>
                <div class="col-auto">
                    <div class="season-2">сезон 2</div>
                </div>
                <div class="col-auto">
                    <div class="season-3">сезон 3</div>
                </div>
            </div>
        </div>

        <!-- Изображения -->
        <div class="container-fluid images-row">
            <div class="row custom-grid">
                <div class="col-auto">
                    <a href="#" class="image-link">
                        <img src="img/image 19.png" alt="Image 1" class="image-item">
                    </a>
                </div>
                <div class="col-auto">
                    <a href="#" class="image-link">
                        <img src="img/image 20.png" alt="Image 2" class="image-item2">
                    </a>
                </div>
                <div class="col-auto">
                    <a href="#" class="image-link">
                        <img src="img/image 21.png" alt="Image 3" class="image-item3">
                    </a>
                </div>
                <div class="col-auto">
                    <a href="#" class="image-link">
                        <img src="img/image 22.png" alt="Image 4" class="image-item4">
                    </a>
                </div>
            </div>
        </div>
        <!-- Актеры и режиссеры -->
        <div class="container-fluid crew-section">
            <div class="crew-title">актеры и режиссеры</div>
            <div class="crew-container">
                <!-- Первый член команды -->
                <div class="crew-member">
                    <div class="crew-avatar">
                        <img src="img/Ellipse 9.png" alt="Хван Дон Хен">
                    </div>
                    <div class="crew-info">
                        <div class="crew-name">хван дон хен</div>
                        <div class="crew-role">режиссер</div>
                    </div>
                </div>
                
                <!-- Второй член команды -->
                <div class="crew-member">
                    <div class="crew-avatar">
                        <img src="img/Ellipse 10.png" alt="Пак Со Джун">
                    </div>
                    <div class="crew-info">
                        <div class="crew-name">ли джон дэ</div>
                        <div class="crew-role">актер</div>
                    </div>
                </div>
                
                <!-- Третий член команды -->
                <div class="crew-member">
                    <div class="crew-avatar">
                        <img src="img/Ellipse 11.png" alt="Ким Джи Вон">
                    </div>
                    <div class="crew-info">
                        <div class="crew-name">пак хэ су</div>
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
                <img src="img/12.jpg" alt="Превью трейлера" class="trailer-preview">
                
                <!-- Кнопка воспроизведения -->
                <div class="play-button"></div>
                
                <!-- Видео-плеер -->
                <video class="video-player" controls>
                    <source src="assets/DZSjVQIAAAA.mp4" type="video/mp4">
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
                        <img src="img/брр (1).png" alt="Поезд в пусан" class="movie-poster">
                        <h3 class="movie-title">Поезд в пусан</h3>
                        <p class="movie-info">2016, Ужасы</p>
                    </div>
                </div>
                
                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="img/брр (13).png" alt="Олдбой" class="movie-poster">
                        <h3 class="movie-title">Олдбой</h3>
                        <p class="movie-info">2003, Триллер</p>
                    </div>
                </div>
                
                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="img/брр (12).png" alt="Мышь" class="movie-poster">
                        <h3 class="movie-title">Мышь</h3>
                        <p class="movie-info">2021, Детектив</p>
                    </div>
                </div>

                <div class="movie-card">
                    <div class="movie-poster-container">
                        <img src="img/брр (11).png" alt="Не слышу зла" class="movie-poster">
                        <h3 class="movie-title">Не слышу зла</h3>
                        <p class="movie-info">2021, Боевик</p>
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
    </footer>
    </main>
    <!-- Bootstrap JS -->
    <script src="script.js"></script>
</body>
</html>