<?php
// admin/dashboard.php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Проверка прав администратора
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$db = getDB();

// Получаем статистику
$stats = [
    'total_users' => $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'client'")->fetch_assoc()['count'] ?? 0,
    'total_appointments' => $db->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'] ?? 0,
    'pending_appointments' => $db->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'")->fetch_assoc()['count'] ?? 0,
];

// Получаем последние записи
$appointments = $db->query("
    SELECT a.*, u.name as client_name 
    FROM appointments a
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC) ?? [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель | Luna Nail</title>
    <style>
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
        .admin-header h1 { color: #d97c97; }
        .admin-nav { 
            background: white; 
            padding: 15px 40px; 
            border-bottom: 1px solid #eee;
            display: flex;
            gap: 10px;
        }
        .admin-nav a {
            padding: 8px 15px;
            text-decoration: none;
            color: #666;
            border-radius: 5px;
        }
        .admin-nav a:hover { background: #f9f2f4; }
        .admin-nav a.active { background: #d97c97; color: white; }
        .dashboard { padding: 30px 40px; max-width: 1200px; margin: 0 auto; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            text-align: center;
        }
        .stat-card h3 { color: #666; margin-bottom: 10px; font-size: 14px; }
        .stat-card .value { font-size: 32px; font-weight: bold; color: #d97c97; }
        .appointments-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f9f2f4; color: #d97c97; }
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d1ecf1; color: #0c5460; }
        .status-completed { background: #d4edda; color: #155724; }
        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-confirm { background: #28a745; color: white; }
        .btn-cancel { background: #dc3545; color: white; }
        .logout-btn { 
            background: #d97c97; 
            color: white; 
            padding: 8px 15px; 
            border-radius: 5px; 
            text-decoration: none;
            margin-left: 10px;
        }
        .back-btn {
            color: #d97c97;
            text-decoration: none;
            margin-right: 20px;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div>
            <a href="../index.php" class="back-btn">← На сайт</a>
            <h1 style="display: inline;">Панель администратора Luna Nail</h1>
        </div>
        <div>
            <span>Администратор: <strong><?php echo $_SESSION['user_name']; ?></strong></span>
            <a href="?logout=1" class="logout-btn">Выйти</a>
        </div>
    </div>
    
    <div class="admin-nav">
        <a href="dashboard.php" class="active"> Дашборд</a>
        <a href="appointments.php"> Записи</a>
        <!-- <a href="users.php"> Клиенты</a> -->
        <a href="services.php"> Услуги</a>
        <!-- <a href="portfolio.php">🖼️ Портфолио</a> -->
    </div>
    
    <div class="dashboard">
        <h2>Статистика</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Всего клиентов</h3>
                <div class="value"><?php echo $stats['total_users']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Всего записей</h3>
                <div class="value"><?php echo $stats['total_appointments']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Ожидают подтверждения</h3>
                <div class="value"><?php echo $stats['pending_appointments']; ?></div>
            </div>
        </div>
        
        <h2>Последние записи</h2>
        <div class="appointments-table">
            <?php if (empty($appointments)): ?>
                <div class="no-data">
                    <p>Записей пока нет</p>
                    <p><small>Как только клиенты начнут записываться, записи появятся здесь</small></p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Клиент</th>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): 
                            $statusClass = 'status-' . $appointment['status'];
                        ?>
                        <tr>
                            <td>#<?php echo $appointment['id']; ?></td>
                            <td><?php echo htmlspecialchars($appointment['client_name'] ?? 'Не указано'); ?></td>
                            <td><?php echo $appointment['appointment_date']; ?></td>
                            <td><?php echo $appointment['appointment_time']; ?></td>
                            <td>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php 
                                    $statusText = [
                                        'pending' => 'Ожидает',
                                        'confirmed' => 'Подтверждена',
                                        'completed' => 'Выполнена',
                                        'cancelled' => 'Отменена'
                                    ];
                                    echo $statusText[$appointment['status']] ?? $appointment['status'];
                                    ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($appointment['status'] == 'pending'): ?>
                                    <button class="btn btn-confirm">✓ Подтвердить</button>
                                    <button class="btn btn-cancel">✕ Отменить</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div style="margin-top: 40px; padding: 20px; background: white; border-radius: 10px;">
            <h3>Быстрые действия</h3>
            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <a href="appointments.php?action=new" style="padding: 10px 20px; background: #C2DD80; color: white; text-decoration: none; border-radius: 5px;">
                     Добавить запись
                </a>
                <a href="services.php?action=new" style="padding: 10px 20px; background: #d97c97; color: white; text-decoration: none; border-radius: 5px;">
                     Добавить услугу
                </a>
                <!-- <a href="#" style="padding: 10px 20px; background: #17a2b8; color: white; text-decoration: none; border-radius: 5px;">
                    📊 Смотреть отчет
                </a> -->
            </div>
        </div>
    </div>
    
    <script>
    // Простые действия для кнопок
    document.addEventListener('DOMContentLoaded', function() {
        // Подтверждение записи
        document.querySelectorAll('.btn-confirm').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Подтвердить запись?')) {
                    this.style.background = '#6c757d';
                    this.textContent = 'Подтверждено';
                    alert('Запись подтверждена!');
                }
            });
        });
        
        // Отмена записи
        document.querySelectorAll('.btn-cancel').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Отменить запись?')) {
                    const row = this.closest('tr');
                    row.style.opacity = '0.5';
                    alert('Запись отменена!');
                }
            });
        });
        
        // Выход с подтверждением
        document.querySelector('.logout-btn').addEventListener('click', function(e) {
            if (!confirm('Выйти из админ-панели?')) {
                e.preventDefault();
            }
        });
    });
    </script>
</body>
</html>