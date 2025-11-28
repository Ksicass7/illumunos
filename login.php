<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход - Illuminos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-body">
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
                                <a class="nav-link active" href="login.php">Профиль</a>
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
    <main class="auth-main">
        <div class="auth-container">
            
            <!-- Вкладки -->
            <div class="auth-tabs">
                <button class="auth-tab active" data-tab="login">Вход</button>
                <button class="auth-tab" data-tab="register">Регистрация</button>
            </div>

            <!-- Сообщения об ошибках -->
            <?php if (isset($_SESSION['auth_errors'])): ?>
                <div class="auth-message error">
                    <?php foreach ($_SESSION['auth_errors'] as $error): ?>
                        <div><?php echo htmlspecialchars($error); ?></div>
                    <?php endforeach; ?>
                    <?php unset($_SESSION['auth_errors']); ?>
                </div>
            <?php endif; ?>

            <!-- Форма входа -->
            <form class="auth-form active" id="loginForm" action="auth_handler.php" method="POST">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="login_username" class="form-label">Имя пользователя или Email</label>
                    <input type="text" class="form-control" id="login_username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="login_password" class="form-label">Пароль</label>
                    <input type="password" class="form-control" id="login_password" name="password" required>
                </div>
                
                <button type="submit" class="auth-btn">Войти</button>
            </form>

            <!-- Форма регистрации -->
            <form class="auth-form" id="registerForm" action="auth_handler.php" method="POST">
                <input type="hidden" name="action" value="register">
                
                <div class="form-group">
                    <label for="reg_username" class="form-label">Имя пользователя</label>
                    <input type="text" class="form-control" id="reg_username" name="username" required minlength="3">
                </div>
                
                <div class="form-group">
                    <label for="reg_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="reg_email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="reg_age" class="form-label">Возраст</label>
                    <input type="number" class="form-control" id="reg_age" name="age" min="1" max="120" required>
                </div>
                
                <div class="form-group">
                    <label for="reg_password" class="form-label">Пароль</label>
                    <input type="password" class="form-control" id="reg_password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="reg_confirm_password" class="form-label">Подтвердите пароль</label>
                    <input type="password" class="form-control" id="reg_confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="auth-btn">Зарегистрироваться</button>
            </form>

            <div class="auth-back">
                <a href="index.php">← Вернуться на главную</a>
            </div>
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
    
    <!-- JavaScript для переключения вкладок -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.auth-tab');
            const forms = document.querySelectorAll('.auth-form');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabName = this.getAttribute('data-tab');
                    
                    // Убираем активный класс у всех вкладок и форм
                    tabs.forEach(t => t.classList.remove('active'));
                    forms.forEach(f => f.classList.remove('active'));
                    
                    // Добавляем активный класс текущей вкладке и форме
                    this.classList.add('active');
                    document.getElementById(tabName + 'Form').classList.add('active');
                });
            });
        });
    </script>
</body>
</html>