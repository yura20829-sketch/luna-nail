<?php
// includes/auth.php
require_once 'config.php';

// Проверка авторизации
function checkAuth() {
    return [
        'isLoggedIn' => isset($_SESSION['user_id']),
        'userName' => $_SESSION['user_name'] ?? '',
        'userRole' => $_SESSION['user_role'] ?? 'guest',
        'userId' => $_SESSION['user_id'] ?? null,
        'isAdmin' => ($_SESSION['user_role'] ?? '') === 'admin'
    ];
}

// Регистрация пользователя
function registerUser($name, $login, $password) {
    $db = getDB();
    
    // Проверка на существующий логин
    $stmt = $db->prepare("SELECT id FROM users WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        return ["success" => false, "message" => "Логин уже занят"];
    }
    
    // Хэшируем пароль
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Сохраняем пользователя
    $stmt = $db->prepare("INSERT INTO users (name, login, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $login, $hashedPassword);
    
    if ($stmt->execute()) {
        $_SESSION['user_id'] = $db->insert_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = 'client';
        return ["success" => true, "user_id" => $db->insert_id];
    }
    
    return ["success" => false, "message" => "Ошибка регистрации"];
}

// Вход пользователя
function loginUser($login, $password) {
    $db = getDB();
    
    $stmt = $db->prepare("SELECT id, name, password, role FROM users WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return ["success" => false, "message" => "Неверный логин или пароль"];
    }
    
    $user = $result->fetch_assoc();
    
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        return ["success" => true];
    }
    
    return ["success" => false, "message" => "Неверный логин или пароль"];
}

// Выход

// includes/auth.php
require_once 'config.php';

// === ВСТАВЬ ЭТО ПРЯМО ЗДЕСЬ ===
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];
    
    $path = dirname($script);
    if ($path === '/') {
        $path = '';
    }
    
    return $protocol . '://' . $host . $path;
}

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
    
    header("Location: " . getBaseUrl() . "/index.php");
    exit;
}
// === КОНЕЦ ВСТАВКИ ===


// Генерация CSRF-токена (защита от взлома)
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
?>