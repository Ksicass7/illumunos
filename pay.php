<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подписки</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
       <link rel="stylesheet" href="assets/css/style5.css"> 
</head>
<body>
   <!-- Шапка -->
   <header class="header-container">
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

   <!-- Баннер подписки -->
   <section class="subscription-banner">
       <div class="subscription-title">Оплата подписки</div>
       <div class="subscription-container">
           <!-- Первая карточка -->
           <div class="subscription-card">
               <div class="subscription-name">все в одном</div>
               <div class="qwerty">
               <div class="subscription-feature-large">236</div>
               <div class="subscription-feature-small">тв каналов</div>
               <div class="subscription-feature-large1">50000</div>
               <div class="subscription-feature-small1">фильмов и сериалов</div>
               <div class="subscription-description">самое необходимое: ТВ, кино, сериалы</div>
            </div>
               <button class="subscription-button">349 р.</button>
           </div>
           
           <!-- Вторая карточка -->
           <div class="subscription-card">
               <div class="subscription-name">start+amediateka</div>
               <div class="qwerty">
               <div class="subscription-feature-large">236</div>
               <div class="subscription-feature-small">тв каналов</div>
               <div class="subscription-feature-large1">50000</div>
               <div class="subscription-feature-small1">фильмов и сериалов</div>
               <div class="subscription-description"> подписка на все кино, сериалы, книги и музыку. Расширенная подписка на аудиокниги, музыку и клипы, тв-каналы, кино и сериалы </div>
            </div>
               <button class="subscription-button">499 р.</button>
           </div>
           
           <!-- Третья карточка -->
           <div class="subscription-card">
               <div class="subscription-name">премиум</div>
               <div class="qwerty">
               <div class="subscription-feature-large">300</div>
               <div class="subscription-feature-small">тв каналов</div>
               <div class="subscription-feature-large1">80000</div>
               <div class="subscription-feature-small1">фильмов и сериалов</div>
               <div class="subscription-description">Cериалы, снятые специально для вас, а также премьерный оригинальный контент ведущих онлайн-кинотеатров: START, viju+, Amediateka. Бесконечный поток музыки с сервисом Wink Музыка. Каналы в 4K.</div>
            </div>
               <button class="subscription-button">1800 р.</button>
           </div>
       </div>
        <div class="subscription-title2">Способы оплаты</div>

<div class="payment-methods-container">
    <div class="payment-methods">
        <!-- Первый способ оплаты -->
        <div class="payment-card">
            <div class="payment-icon">
                <!--  иконка СБП -->
                <i class="bi bi-phone" style="font-size: 93px; color: rgb(6, 0, 0);"></i>
            </div>
            <div class="payment-text">СБП</div>
        </div>
        
        <!-- Второй способ оплаты -->
        <div class="payment-card">
            <div class="payment-icon">
                <!-- Здесь будет иконка рассрочки -->
                <i class="bi bi-credit-card" style="font-size: 93px; color: rgb(0, 0, 0);"></i>
            </div>
            <div class="payment-text">РАССРОЧКА</div>
        </div>
        
        <!-- Третий способ оплаты -->
        <div class="payment-card">
            <div class="payment-icon">
                <!-- иконка новой карты -->
                <i class="bi bi-wallet2" style="font-size: 93px; color: rgb(0, 0, 0);"></i>
            </div>
            <div class="payment-text">НОВАЯ КАРТА</div>
        </div>
    </div>
    
    <!-- Кнопка оформления -->
    <button class="payment-submit-button">оформить</button>
</div>
   </section>
   
    <!-- Основное содержимое страницы -->
    <main class="main-content">
      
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
                 <li><a href="/index.php">Главная</a></li>
                <li><a href="/series.php">Сериалы</a></li>
                <li><a href="/movie.php">Фильмы</a></li>
                <li><a href="/account.php">Профиль</a></li>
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