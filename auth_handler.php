<?php
/**
 * Обработчик форм аутентификации
 */

session_start();
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $result = loginUser($username, $password);
    
    if ($result['success']) {
        // Перенаправляем в зависимости от роли
        if ($_SESSION['role'] === 'admin') {
            header('Location: admin.php');
        } elseif ($_SESSION['role'] === 'subscriber') {
            header('Location: subscriber.php');
        } else {
            header('Location: account.php');
        }
        exit;
    } else {
        $_SESSION['auth_errors'] = $result['errors'];
        header('Location: login.php');
        exit;
    }
    
} elseif ($action === 'register') {
    $userData = [
        'username' => trim($_POST['username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'full_name' => trim($_POST['full_name'] ?? ''),
        'age' => intval($_POST['age'] ?? 0)
    ];
    
    $result = registerUser($userData);
    
    if ($result['success']) {
        header('Location: account.php');
        exit;
    } else {
        $_SESSION['auth_errors'] = $result['errors'];
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
?>