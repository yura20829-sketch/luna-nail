<?php
// api/save_appointment.php
require_once '../includes/config.php';

// Начинаем сессию
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// ВРЕМЕННО: включим отладку
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Проверяем авторизацию
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация', 'debug' => ['session' => $_SESSION]]);
    exit;
}

// Получаем данные из POST запроса
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Для отладки
error_log("Получены данные: " . print_r($data, true));

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Некорректные данные JSON', 'input' => $input]);
    exit;
}

// Проверяем обязательные поля
$required = ['specialist_name', 'appointment_date', 'appointment_time', 'services', 'total_price'];
foreach ($required as $field) {
    if (!isset($data[$field]) || empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => "Поле '$field' обязательно", 'data' => $data]);
        exit;
    }
}

try {
    $db = getDB();
    
    // Проверяем подключение
    if ($db->connect_error) {
        throw new Exception("Ошибка подключения к БД: " . $db->connect_error);
    }
    
    // Экранируем данные для безопасности
    $userId = intval($_SESSION['user_id']);
    $specialistName = $db->real_escape_string($data['specialist_name']);
    $appointmentDate = $db->real_escape_string($data['appointment_date']);
    $appointmentTime = $db->real_escape_string($data['appointment_time']);
    $servicesJson = json_encode($data['services'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $totalPrice = floatval($data['total_price']);
    
    // Проверяем, существует ли пользователь
    $userCheck = $db->query("SELECT id FROM users WHERE id = $userId");
    if (!$userCheck || $userCheck->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Пользователь не найден', 'user_id' => $userId]);
        exit;
    }
    
    // Сохраняем запись
    $sql = "INSERT INTO appointments (user_id, specialist_name, appointment_date, appointment_time, services, total_price, status) 
            VALUES ('$userId', '$specialistName', '$appointmentDate', '$appointmentTime', '$servicesJson', '$totalPrice', 'pending')";
    
    error_log("SQL запрос: " . $sql);
    
    if ($db->query($sql)) {
        $appointmentId = $db->insert_id;
        echo json_encode([
            'success' => true, 
            'appointment_id' => $appointmentId,
            'debug' => [
                'sql' => $sql,
                'affected_rows' => $db->affected_rows,
                'insert_id' => $appointmentId
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка сохранения: ' . $db->error, 'sql' => $sql]);
    }
    
    $db->close();
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Исключение: ' . $e->getMessage()]);
}
?>