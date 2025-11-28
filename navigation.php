<?php
/**
 * Навигационное меню для всех страниц
 * Включает кнопку выхода для авторизованных пользователей
 */

require_once 'auth.php';
?>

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
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Главная</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'series.php' ? 'active' : ''; ?>" href="series.php">Сериалы</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'movie.php' ? 'active' : ''; ?>" href="movie.php">Фильмы</a>
                        </li>
                        <li class="nav-item">
                            <?php if (isLoggedIn()): ?>
                                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'account.php' ? 'active' : ''; ?>" href="account.php">Профиль</a>
                            <?php else: ?>
                                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : ''; ?>" href="login.php">Войти</a>
                            <?php endif; ?>
                        </li>
                        <?php if (isLoggedIn() && $_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : ''; ?>" href="admin.php">Админ-панель</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <div class="d-flex align-items-center">
                        <form class="d-flex me-3" id="searchForm">
                            <input class="form-control search-box" 
                                type="search" 
                                placeholder="Поиск" 
                                aria-label="Search" 
                                id="searchInput">
                        </form>
                        
                        <?php if (isLoggedIn()): ?>
                            <a href="logout.php" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right"></i> Выйти
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>