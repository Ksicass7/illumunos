<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <!-- Css -->
    <link rel="stylesheet" href="assets/css/style.css"> 
</head>
<body>
    <!-- Баннер -->
   <section class="banner" style="background-image: url('img/image 4 (1).png'); background-size: cover; background-position: center;">
        <div class="banner-content-wrapper">
            <img src="img/110527-edited-free (carve.photos) 1 (1) 1.png" alt="Ру" class="banner-poster">
            <p class="banner-description">
                После рехаба бунтарка Ру заново привыкает к школьной жизни.<br>
                Самая откровенная подростковая драма <br>десятилетия
            </p>
            <div class="banner-buttons">
                <button class="watch-btn">Смотреть</button>
                <a href="#" class="read-more">
                    Читать больше
                    <svg viewBox="0 0 60 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 12H50" stroke="#3A0A22" stroke-width="2" stroke-linecap="round"/>
                        <path d="M50 12L40 6M50 12L40 18" stroke="#3A0A22" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </a>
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
    
     <!-- Основное содержимое страницы -->
    <main class="main-content">
        <h2 class="section-title">Сейчас смотрят</h2>
        
        <div class="movies-row">
            <!-- Карточка 1 -->
            <div class="movie-card">
                <div class="movie-number">1</div>
                <div class="movie-rating"><span>8.5</span></div>
                <div class="movie-poster-container">
                    <img src="img/image 6.png" class="movie-poster">
                    <div class="movie-text-container">
                        <h3 class="movie-title">Сверхъестественное</h3>
                        <p class="movie-info">2005, Боевик, Фантастика</p>
                    </div>
                </div>
            </div>
            
            <!-- Карточка 2 -->
            <div class="movie-card">
                <div class="movie-number">2</div>
                <div class="movie-rating"><span>7.8</span></div>
                <div class="movie-poster-container">
                    <img src="img/image 8.png" alt="Блудный сын" class="movie-poster">
                    <h3 class="movie-title">Блудный сын</h3>
                    <p class="movie-info">2019, Драма</p>
                </div>
            </div>
            
            <!-- Карточка 3 -->
            <div class="movie-card">
                <div class="movie-number">3</div>
                <div class="movie-rating"><span>6.9</span></div>
                <div class="movie-poster-container">
                    <img src="img/image 7.png" alt="Анора" class="movie-poster">
                    <h3 class="movie-title">Анора</h3>
                    <p class="movie-info">2025, Драма</p>
                </div>
            </div>
        </div>
         <h2 class="section-titl">Новинки</h2>
    
    <div class="movies-row1">
        <!-- Карточка 1 -->
        <div class="movie-card">
            <div class="movie-rating1"><span>NEW</span></div>
            <div class="movie-poster-container">
                <img src="img/image 6 (1).png" alt="Дюна: Часть вторая" class="movie-poster">
                <h3 class="movie-title">F1</h3>
                <p class="movie-info">2025 Боевик, Драма</p>
            </div>
        </div>
        
        <!-- Карточка 2 -->
        <div class="movie-card">
            <div class="movie-rating1"><span>NEW</span></div>
            <div class="movie-poster-container">
                <img src="img/image 7 (1).png" alt="Безумный Макс: Фуриоса" class="movie-poster">
                <h3 class="movie-title">Лило и Стич</h3>
                <p class="movie-info">2025, Фантастика</p>
            </div>
        </div>
        
        <!-- Карточка 3 -->
        <div class="movie-card">
            <div class="movie-rating1"><span>NEW</span></div>
            <div class="movie-poster-container">
                <img src="img/image 8 (2).png" alt="Гладиатор 2" class="movie-poster">
                <h3 class="movie-title">Мастер</h3>
                <p class="movie-info">2025, Боевик</p>
            </div>
        </div>

        <!-- Карточка 4 -->
        <div class="movie-card">
            <div class="movie-rating1"><span>NEW</span></div>
            <div class="movie-poster-container">
                <img src="img/image 9.png" alt="Дедпул и Росомаха" class="movie-poster">
                <h3 class="movie-title">Торнадо</h3>
                <p class="movie-info">2025, Боевик</p>
            </div>
        </div>
    </div>
   <div class="genres-container">
    <div class="genres-list">
        <span class="genre-item active" data-genre="all">все</span>
        <span class="genre-item" data-genre="drama">драмы</span>
        <span class="genre-item" data-genre="horror">ужасы</span>
        <span class="genre-item" data-genre="comedy">комедии</span>
        <span class="genre-item" data-genre="detective">детектив</span>
    </div>
</div>
<!-- Добавьте этот контейнер -->
<div class="movies-container">
    <div class="movies-row1" data-genre="drama">
        <!-- Карточка 1 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="drama1" data-title="F1" data-year="2025" data-genre="Боевик, Драма" data-img="img/image 6 (1).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 6 (1).png" alt="F1" class="movie-poster">
                <h3 class="movie-title">F1</h3>
                <p class="movie-info">2025 Боевик, Драма</p>
            </div>
        </div>
        
        <!-- Карточка 2 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="drama2" data-title="Красный дракон" data-year="2015" data-genre="Драма" data-img="img/image 7 (2).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 7 (2).png" alt="Красный дракон" class="movie-poster">
                <h3 class="movie-title">Красный дракон</h3>
                <p class="movie-info">2015, Драма</p>
            </div>
        </div>
        
        <!-- Карточка 3 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="drama3" data-title="Пункт назначения" data-year="2020" data-genre="Драма" data-img="img/image 8 (3).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 8 (3).png" alt="Пункт назначения" class="movie-poster">
                <h3 class="movie-title">Пункт назначения</h3>
                <p class="movie-info">2020, Драма</p>
            </div>
        </div>

        <!-- Карточка 4 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="drama4" data-title="Гангстер" data-year="2025" data-genre="Драма" data-img="img/image 9 (1).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 9 (1).png" alt="Гангстер" class="movie-poster">
                <h3 class="movie-title">Гангстер</h3>
                <p class="movie-info">2025, Драма</p>
            </div>
        </div>
    </div>
    
    <div class="movies-row1" data-genre="horror">
        <!-- Карточка 1 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="horror1" data-title="И гаснет свет" data-year="2025" data-genre="Ужасы" data-img="img/image 6 (2).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 6 (2).png" alt="И гаснет свет" class="movie-poster">
                <h3 class="movie-title">И гаснет свет</h3>
                <p class="movie-info">2025, Ужасы</p>
            </div>
        </div>
        
        <!-- Карточка 2 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="horror2" data-title="Верни ее из метрвых" data-year="2025" data-genre="Ужасы" data-img="img/image 7 (3).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 7 (3).png" alt="Верни ее из метрвых" class="movie-poster">
                <h3 class="movie-title">Верни ее из метрвых</h3>
                <p class="movie-info">2025, Ужасы</p>
            </div>
        </div>
        
        <!-- Карточка 3 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="horror3" data-title="Репортаж" data-year="2022" data-genre="Ужасы" data-img="img/image 8 (5).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 8 (5).png" alt="Репортаж" class="movie-poster">
                <h3 class="movie-title">Репортаж</h3>
                <p class="movie-info">2022, Ужасы</p>
            </div>
        </div>

        <!-- Карточка 4 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="horror4" data-title="Чужие" data-year="2020" data-genre="Ужасы" data-img="img/image 9 (2).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 9 (2).png" alt="Чужие" class="movie-poster">
                <h3 class="movie-title">Чужие</h3>
                <p class="movie-info">2020, Ужасы</p>
            </div>
        </div>
    </div>
    
    <div class="movies-row1" data-genre="detective">
        <!-- Карточка 1 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="detective1" data-title="Читая мысли" data-year="2019" data-genre="Детектив" data-img="img/image 6 (3).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 6 (3).png" alt="Читая мысли" class="movie-poster">
                <h3 class="movie-title">Читая мысли</h3>
                <p class="movie-info">2019, Детектив</p>
            </div>
        </div>
        
        <!-- Карточка 2 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="detective2" data-title="Не говори ни слова" data-year="2005" data-genre="Детектив" data-img="img/image 7 (4).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 7 (4).png" alt="Не говори ни слова" class="movie-poster">
                <h3 class="movie-title">Не говори ни слова</h3>
                <p class="movie-info">2005, Детектив</p>
            </div>
        </div>
        
        <!-- Карточка 3 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="detective3" data-title="11:14" data-year="2025" data-genre="Детектив" data-img="img/image 8 (6).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 8 (6).png" alt="11:14" class="movie-poster">
                <h3 class="movie-title">11:14</h3>
                <p class="movie-info">2025, Детектив</p>
            </div>
        </div>

        <!-- Карточка 4 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="detective4" data-title="Приют" data-year="2006" data-genre="Детектив" data-img="img/image 9 (4).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 9 (4).png" alt="Приют" class="movie-poster">
                <h3 class="movie-title">Приют</h3>
                <p class="movie-info">2006, Детектив</p>
            </div>
        </div>
    </div>
    
    <div class="movies-row1" data-genre="comedy">
        <!-- Карточка 1 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="comedy1" data-title="Подмена" data-year="2002" data-genre="Комедия" data-img="img/image 6 (4).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 6 (4).png" alt="Подмена" class="movie-poster">
                <h3 class="movie-title">Подмена</h3>
                <p class="movie-info">2002, Комедия</p>
            </div>
        </div>
        
        <!-- Карточка 2 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="comedy2" data-title="Ноттинг Хилл" data-year="2015" data-genre="Комедия" data-img="img/image 7 (5).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 7 (5).png" alt="Ноттинг Хилл" class="movie-poster">
                <h3 class="movie-title">Ноттинг Хилл</h3>
                <p class="movie-info">2015, Комедия</p>
            </div>
        </div>
        
        <!-- Карточка 3 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="comedy3" data-title="Мертвые умирают" data-year="2025" data-genre="Комедия" data-img="img/image 8 (7).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 8 (7).png" alt="Мертвые умирают" class="movie-poster">
                <h3 class="movie-title">Мертвые умирают</h3>
                <p class="movie-info">2025, Комедия</p>
            </div>
        </div>

        <!-- Карточка 4 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                <button class="favorite-btn" data-id="comedy4" data-title="Люди в черном" data-year="1995" data-genre="Комедия" data-img="img/image 9 (5).png">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="white"/>
                    </svg>
                </button>
                <img src="img/image 9 (5).png" alt="Люди в черном" class="movie-poster">
                <h3 class="movie-title">Люди в черном</h3>
                <p class="movie-info">1995, Комедия</p>
            </div>
        </div>
    </div>
    <h2 class="section-titl">Похожее на просмотренное</h2>
    <div class="movies-row2">
        <!-- Карточка 1 -->
        <div class="movie-card">
            <div class="movie-poster-container">
                 <div class="movie-rating2"><span>7.3</span></div>
                <img src="img/image 12.png" alt="Дюна: Часть вторая" class="movie-poster">
                <h3 class="movie-title">Балерина</h3>
                <p class="movie-info">2025 Боевик, Триллер</p>
            </div>
        </div>
        
        <!-- Карточка 2 -->
        <div class="movie-card">
            <div class="movie-poster-containerr">
                 <div class="movie-rating"><span>8.5</span></div>
                <img src="img/image 8 (8).png" alt="Безумный Макс: Фуриоса" class="movie-poster">
                <h3 class="movie-title">Экзорцист 2</h3>
                <p class="movie-info">2025, Ужасы</p>
            </div>
        </div>
        
        <!-- Карточка 3 -->
        <div class="movie-card">
            <div class="movie-poster-containerrr">
                 <div class="movie-rating3"><span>9.5</span></div>
                <img src="img/image 9 (6).png" alt="Гладиатор 2" class="movie-poster">
                <h3 class="movie-title">Майнкрафт</h3>
                <p class="movie-info">2025, Фэнтези</p>
            </div>
        </div>
</main>
    </main>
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
    
</body>
</html> 