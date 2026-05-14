<?php
// luna_nail/api/admin_login.php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $login = trim($data['login'] ?? '');
    $password = $data['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        echo json_encode(["success" => false, "message" => "Заполните все поля"]);
        exit;
    }
    
    $db = getDB();
    
    // Проверяем есть ли пользователь с правами админа
    $stmt = $db->prepare("SELECT id, name, password, role FROM users WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Если админа нет - создаем первого админа
        if ($login === 'admin' && $password === 'admin123') {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $db->prepare("INSERT INTO users (name, login, password, role) VALUES (?, ?, ?, 'admin')");
            $adminName = 'Администратор';
            $stmt->bind_param("sss", $adminName, $login, $hashedPassword);
            
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $db->insert_id;
                $_SESSION['user_name'] = $adminName;
                $_SESSION['user_role'] = 'admin';
                echo json_encode(["success" => true]);
                exit;
            }
        }
        
        echo json_encode(["success" => false, "message" => "Неверные данные для входа"]);
        exit;
    }
    
    $user = $result->fetch_assoc();
    
    if (password_verify($password, $user['password']) && $user['role'] === 'admin') {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = 'admin';
    
    // Вместо редиректа возвращаем success
    echo json_encode([
        "success" => true, 
        "redirect" => "admin/dashboard.php"
    ]);
    exit;
}
}
?>