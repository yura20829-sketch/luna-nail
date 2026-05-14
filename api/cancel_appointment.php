<?php
// api/cancel_appointment.php
require_once '../includes/config.php';
require_once '../includes/auth.php';

session_start();
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit;
}

// Получаем данные
$data = json_decode(file_get_contents('php://input'), true);
$appointmentId = $data['appointment_id'] ?? null;

if (!$appointmentId) {
    echo json_encode(['success' => false, 'message' => 'Не указан ID записи']);
    exit;
}

try {
    // Проверяем, принадлежит ли запись текущему пользователю
    $stmt = $pdo->prepare("SELECT user_id FROM appointments WHERE id = ?");
    $stmt->execute([$appointmentId]);
    $appointment = $stmt->fetch();
    
    if (!$appointment) {
        echo json_encode(['success' => false, 'message' => 'Запись не найдена']);
        exit;
    }
    
    if ($appointment['user_id'] != $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'Недостаточно прав']);
        exit;
    }
    
    // Обновляем статус
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
    $stmt->execute([$appointmentId]);
    
    echo json_encode(['success' => true, 'message' => 'Запись отменена']);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных']);
}