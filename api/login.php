<?php
// api/login.php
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
    
    $result = loginUser($login, $password);
    echo json_encode($result);
}
?>