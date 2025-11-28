<?php
/**
 * Система аутентификации пользователей
 */

session_start();
require_once 'database.php';

/**
 * Авторизация пользователя
 */
function loginUser($username, $password) {
    $pdo = getDBConnection();
    
    // Специальные пользователи
    $specialUsers = [
        'admin' => [
            'password' => 'admin123',
            'role' => 'admin',
            'subscription_type' => 'premium'
        ],
        'subscriber' => [
            'password' => 'subscriber123', 
            'role' => 'subscriber',
            'subscription_type' => 'premium'
        ]
    ];
    
    try {
        // Проверяем специальных пользователей
        if (isset($specialUsers[$username]) && $password === $specialUsers[$username]['password']) {
            return handleSpecialUserLogin($username, $specialUsers[$username]);
        }
        
        // Обычная авторизация через базу данных
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Успешная авторизация
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            
            return ['success' => true, 'message' => 'Авторизация успешна!'];
        } else {
            return ['success' => false, 'errors' => ['Неверное имя пользователя или пароль']];
        }
        
    } catch (PDOException $e) {
        return ['success' => false, 'errors' => ['Ошибка базы данных: ' . $e->getMessage()]];
    }
}

/**
 * Обработка входа специальных пользователей
 */
function handleSpecialUserLogin($username, $userData) {
    $pdo = getDBConnection();
    
    try {
        // Проверяем, существует ли пользователь
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            // Создаем нового специального пользователя
            $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
            $email = $username . '@illuminos.com';
            
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, role, subscription_type, age) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $username,
                $email,
                $hashedPassword,
                $username,
                $userData['role'],
                $userData['subscription_type'],
                18
            ]);
            
            $user_id = $pdo->lastInsertId();
        } else {
            $user_id = $user['id'];
            
            // Обновляем данные, если нужно
            if ($user['role'] !== $userData['role']) {
                $stmt = $pdo->prepare("UPDATE users SET role = ?, subscription_type = ? WHERE username = ?");
                $stmt->execute([$userData['role'], $userData['subscription_type'], $username]);
            }
        }
        
        // Устанавливаем сессию
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $userData['role'];
        $_SESSION['full_name'] = $username;
        
        return ['success' => true, 'message' => 'Авторизация успешна!'];
        
    } catch (PDOException $e) {
        return ['success' => false, 'errors' => ['Ошибка базы данных: ' . $e->getMessage()]];
    }
}

/**
 * Регистрация нового пользователя
 */
function registerUser($userData) {
    $pdo = getDBConnection();
    
    // Валидация данных
    $errors = validateUserData($userData, true);
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    try {
        // Проверяем, существует ли пользователь
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$userData['username'], $userData['email']]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'errors' => ['Пользователь с таким именем или email уже существует']];
        }
        
        // Проверяем, не пытается ли зарегистрироваться под специальными логинами
        $specialUsers = ['admin', 'subscriber'];
        if (in_array($userData['username'], $specialUsers)) {
            return ['success' => false, 'errors' => ['Это имя пользователя зарезервировано']];
        }
        
        // Обычный пользователь
        $role = 'user';
        $subscription_type = 'none';
        
        // Хешируем пароль
        $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
        
        // Сохраняем пользователя
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, age, role, subscription_type) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $userData['username'],
            $userData['email'],
            $hashedPassword,
            $userData['full_name'],
            $userData['age'],
            $role,
            $subscription_type
        ]);
        
        // Авторизуем пользователя
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['username'] = $userData['username'];
        $_SESSION['role'] = $role;
        $_SESSION['full_name'] = $userData['full_name'];
        
        return ['success' => true, 'message' => 'Регистрация успешна!'];
        
    } catch (PDOException $e) {
        return ['success' => false, 'errors' => ['Ошибка базы данных: ' . $e->getMessage()]];
    }
}

/**
 * Валидация данных пользователя
 */
function validateUserData($data, $isRegistration = false) {
    $errors = [];
    
    if ($isRegistration) {
        if (empty($data['username']) || strlen($data['username']) < 3) {
            $errors[] = 'Имя пользователя должно содержать минимум 3 символа';
        }
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Введите корректный email';
        }
        
        if (empty($data['password']) || strlen($data['password']) < 6) {
            $errors[] = 'Пароль должен содержать минимум 6 символов';
        }
        
        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = 'Пароли не совпадают';
        }
    }
    
    if (empty($data['username'])) {
        $errors[] = 'Введите имя пользователя';
    }
    
    if (empty($data['password'])) {
        $errors[] = 'Введите пароль';
    }
    
    return $errors;
}

/**
 * Проверка авторизации пользователя
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Получение данных текущего пользователя
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT *, 
                          CASE 
                            WHEN subscription_type = 'premium' THEN 'Премиум'
                            WHEN subscription_type = 'basic' THEN 'Базовый'
                            ELSE 'Отсутствует'
                          END as subscription_type_display
                          FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Добавляем данные по умолчанию
    if ($user) {
        $user['avatar_url'] = $user['avatar_url'] ?: 'img/image 26.png';
        $user['full_name'] = $user['full_name'] ?: $user['username'];
    }
    
    return $user;
}

/**
 * Выход пользователя
 */
function logout() {
    $_SESSION = array();
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    header('Location: login.php');
    exit;
}

/**
 * Проверка прав администратора
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

/**
 * Проверка прав подписчика
 */
function isSubscriber() {
    return isLoggedIn() && $_SESSION['role'] === 'subscriber';
}
?> 