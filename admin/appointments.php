<?php
// admin/appointments.php
require_once '../includes/config.php';

// Начинаем сессию
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Проверка прав администратора
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$db = getDB();

// Обработка действий
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id'] ?? 0);
    
    if ($id > 0) {
        switch($action) {
            case 'confirm':
                $db->query("UPDATE appointments SET status = 'confirmed' WHERE id = $id");
                break;
            case 'cancel':
                $db->query("UPDATE appointments SET status = 'cancelled' WHERE id = $id");
                break;
            case 'complete':
                $db->query("UPDATE appointments SET status = 'completed' WHERE id = $id");
                break;
            case 'delete':
                $db->query("DELETE FROM appointments WHERE id = $id");
                break;
        }
    }
    
    header("Location: appointments.php");
    exit;
}

// Получаем все записи с фильтрацией
$status = $_GET['status'] ?? 'all';
$where = "";
if (in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'])) {
    $where = "WHERE a.status = '$status'";
}

$sql = "
    SELECT a.*, u.name as client_name, u.phone as client_phone
    FROM appointments a
    LEFT JOIN users u ON a.user_id = u.id
    $where
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
";

$result = $db->query($sql);
$appointments = [];
if ($result) {
    $appointments = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление записями | Админ-панель</title>
    <style>
        /* Добавьте сюда стили из предыдущего сообщения или оставьте ваши */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f5f5f5; font-family: Arial, sans-serif; }
        .admin-header {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        /* ... остальные стили ... */
    </style>
</head>
<body>
    <div class="admin-header">
        <div>
            <a href="../index.php" style="color: #d97c97; text-decoration: none; margin-right: 20px;">← На сайт</a>
            <a href="dashboard.php" style="color: #d97c97; text-decoration: none; margin-right: 20px;"> Дашборд</a>
            <h1 style="display: inline;">Управление записями</h1>
        </div>
        <div>
            <span>Администратор: <strong><?php echo $_SESSION['user_name'] ?? 'Админ'; ?></strong></span>
            <a href="?logout=1" style="background: #d97c97; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; margin-left: 10px;">Выйти</a>
        </div>
    </div>
    
    <div style="background: white; padding: 15px 40px; border-bottom: 1px solid #eee; display: flex; gap: 10px;">
        <a href="dashboard.php" style="padding: 8px 15px; text-decoration: none; color: #666; border-radius: 5px;"> Дашборд</a>
        <a href="appointments.php" style="padding: 8px 15px; text-decoration: none; color: white; border-radius: 5px; background: #d97c97;"> Записи</a>
        <!-- <a href="users.php" style="padding: 8px 15px; text-decoration: none; color: #666; border-radius: 5px;">👥 Клиенты</a> -->
        <a href="services.php" style="padding: 8px 15px; text-decoration: none; color: #666; border-radius: 5px;"> Услуги</a>
    </div>
    
    <div style="padding: 30px 40px; max-width: 1400px; margin: 0 auto;">
        <div style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
            <a href="?status=all" style="padding: 8px 20px; background: white; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #666;">Все</a>
            <a href="?status=pending" style="padding: 8px 20px; background: white; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #666;">Ожидают</a>
            <a href="?status=confirmed" style="padding: 8px 20px; background: white; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #666;">Подтверждены</a>
            <a href="?status=completed" style="padding: 8px 20px; background: white; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #666;">Выполнены</a>
            <a href="?status=cancelled" style="padding: 8px 20px; background: white; border: 1px solid #ddd; border-radius: 5px; text-decoration: none; color: #666;">Отменены</a>
        </div>
        
        <div style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
            <?php if (empty($appointments)): ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <p>Записей нет</p>
                </div>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="padding: 15px; text-align: left; background: #f9f2f4; color: #d97c97;">ID</th>
                            <th style="padding: 15px; text-align: left; background: #f9f2f4; color: #d97c97;">Клиент</th>
                            <th style="padding: 15px; text-align: left; background: #f9f2f4; color: #d97c97;">Специалист</th>
                            <th style="padding: 15px; text-align: left; background: #f9f2f4; color: #d97c97;">Дата и время</th>
                            <th style="padding: 15px; text-align: left; background: #f9f2f4; color: #d97c97;">Сумма</th>
                            <th style="padding: 15px; text-align: left; background: #f9f2f4; color: #d97c97;">Статус</th>
                            <th style="padding: 15px; text-align: left; background: #f9f2f4; color: #d97c97;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): 
                            $statusColors = [
                                'pending' => 'background: #fff3cd; color: #856404;',
                                'confirmed' => 'background: #d1ecf1; color: #0c5460;',
                                'completed' => 'background: #d4edda; color: #155724;',
                                'cancelled' => 'background: #f8d7da; color: #721c24;'
                            ];
                            $statusTexts = [
                                'pending' => 'Ожидает',
                                'confirmed' => 'Подтверждена',
                                'completed' => 'Выполнена',
                                'cancelled' => 'Отменена'
                            ];
                        ?>
                        <tr>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">#<?php echo $appointment['id']; ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($appointment['client_name'] ?? 'Не указано'); ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($appointment['specialist_name']); ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <?php echo date('d.m.Y', strtotime($appointment['appointment_date'])); ?><br>
                                <small><?php echo $appointment['appointment_time']; ?></small>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;"><?php echo $appointment['total_price']; ?> ₽</td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <span style="padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; <?php echo $statusColors[$appointment['status']] ?? ''; ?>">
                                    <?php echo $statusTexts[$appointment['status']] ?? $appointment['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #eee;">
                                <?php if ($appointment['status'] == 'pending'): ?>
                                    <a href="?action=confirm&id=<?php echo $appointment['id']; ?>" style="padding: 5px 10px; background: #28a745; color: white; border-radius: 4px; text-decoration: none; font-size: 12px;" onclick="return confirm('Подтвердить запись #<?php echo $appointment['id']; ?>?')">✓ Подтвердить</a>
                                    <a href="?action=cancel&id=<?php echo $appointment['id']; ?>" style="padding: 5px 10px; background: #dc3545; color: white; border-radius: 4px; text-decoration: none; font-size: 12px;" onclick="return confirm('Отменить запись #<?php echo $appointment['id']; ?>?')">✕ Отменить</a>
                                <?php elseif ($appointment['status'] == 'confirmed'): ?>
                                    <a href="?action=complete&id=<?php echo $appointment['id']; ?>" style="padding: 5px 10px; background: #007bff; color: white; border-radius: 4px; text-decoration: none; font-size: 12px;" onclick="return confirm('Отметить как выполненную #<?php echo $appointment['id']; ?>?')">✓ Выполнена</a>
                                <?php endif; ?>
                                <a href="?action=delete&id=<?php echo $appointment['id']; ?>" style="padding: 5px 10px; background: #6c757d; color: white; border-radius: 4px; text-decoration: none; font-size: 12px;" onclick="return confirm('Удалить запись #<?php echo $appointment['id']; ?>?')">🗑️ Удалить</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>