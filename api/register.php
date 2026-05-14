<?php
// api/register.php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные из формы
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = trim($data['name'] ?? '');
    $login = trim($data['login'] ?? '');
    $password = $data['password'] ?? '';
    $confirm = $data['confirm'] ?? '';
    $consent = $data['consent'] ?? false;
    
    // Проверки
    if (empty($name) || empty($login) || empty($password) || empty($confirm)) {
        echo json_encode(["success" => false, "message" => "Заполните все поля"]);
        exit;
    }
    
    if ($password !== $confirm) {
        echo json_encode(["success" => false, "message" => "Пароли не совпадают"]);
        exit;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(["success" => false, "message" => "Пароль должен быть не менее 6 символов"]);
        exit;
    }
    
    if (!$consent) {
        echo json_encode(["success" => false, "message" => "Необходимо согласие на обработку данных"]);
        exit;
    }
    
    // Регистрируем пользователя
    $result = registerUser($name, $login, $password);
    echo json_encode($result);
}
?>