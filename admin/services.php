<?php
// admin/services.php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Проверка прав администратора
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$db = getDB();
$message = '';
$error = '';

// Обработка добавления новой услуги
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_service') {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $duration = intval($_POST['duration']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($name) || $price <= 0) {
            $error = 'Заполните обязательные поля: название и цена';
        } else {
            $stmt = $db->prepare("INSERT INTO services (name, description, price, category, duration, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsii", $name, $description, $price, $category, $duration, $is_active);
            
            if ($stmt->execute()) {
                $message = 'Услуга успешно добавлена!';
            } else {
                $error = 'Ошибка при добавлении услуги: ' . $db->error;
            }
        }
    }
    
    // Обработка обновления услуги
    if ($_POST['action'] === 'update_service') {
        $id = intval($_POST['id']);
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $duration = intval($_POST['duration']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $db->prepare("UPDATE services SET name = ?, description = ?, price = ?, category = ?, duration = ?, is_active = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ssdsiii", $name, $description, $price, $category, $duration, $is_active, $id);
        
        if ($stmt->execute()) {
            $message = 'Услуга успешно обновлена!';
        } else {
            $error = 'Ошибка при обновлении услуги: ' . $db->error;
        }
    }
    
    // Обработка удаления услуги
    if ($_POST['action'] === 'delete_service') {
        $id = intval($_POST['id']);
        $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $message = 'Услуга успешно удалена!';
        } else {
            $error = 'Ошибка при удалении услуги: ' . $db->error;
        }
    }
}

// Получаем все услуги
$services = $db->query("SELECT * FROM services ORDER BY category, sort_order, name")->fetch_all(MYSQLI_ASSOC);
$categories = ['manicure' => 'Маникюр', 'pedicure' => 'Педикюр', 'design' => 'Дизайн', 'other' => 'Прочее'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление услугами | Админ-панель Luna Nail</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: linear-gradient(135deg, #f9f2f4 0%, #f5e6ea 100%);
            font-family: Arial, sans-serif;
            color: #6b4a4a;
        }
        .admin-header {
            background: white;
            padding: 20px 40px;
            box-shadow: 0 4px 12px rgba(217, 124, 151, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #d97c97;
        }
        .admin-header h1 { 
            color: #d97c97; 
            font-size: 24px;
            font-weight: 600;
        }
        .admin-nav { 
            background: rgba(255, 255, 255, 0.95);
            padding: 15px 40px; 
            border-bottom: 1px solid rgba(217, 124, 151, 0.1);
            display: flex;
            gap: 5px;
            backdrop-filter: blur(10px);
        }
        .admin-nav a {
            padding: 10px 20px;
            text-decoration: none;
            color: #6b4a4a;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .admin-nav a:hover { 
            background: rgba(217, 124, 151, 0.1); 
            color: #d97c97;
        }
        .admin-nav a.active { 
            background: #d97c97; 
            color: white;
            box-shadow: 0 4px 8px rgba(217, 124, 151, 0.3);
        }
        .dashboard { 
            padding: 30px 40px; 
            max-width: 1400px; 
            margin: 0 auto;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-header h2 {
            color: #d97c97;
            font-size: 28px;
            font-weight: 500;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #d97c97 0%, #c26a86 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(217, 124, 151, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(217, 124, 151, 0.4);
        }
        .btn-secondary {
            background: rgba(217, 124, 151, 0.1);
            color: #d97c97;
            border: 1px solid rgba(217, 124, 151, 0.3);
        }
        .btn-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }
        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #155724;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }
        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            color: #721c24;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .service-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(217, 124, 151, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(217, 124, 151, 0.1);
            position: relative;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(217, 124, 151, 0.2);
        }
        .service-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(217, 124, 151, 0.1);
        }
        .service-name {
            font-size: 18px;
            font-weight: 600;
            color: #6b4a4a;
            flex: 1;
        }
        .service-price {
            font-size: 22px;
            font-weight: 700;
            color: #d97c97;
            white-space: nowrap;
            margin-left: 15px;
        }
        .service-category {
            display: inline-block;
            padding: 4px 12px;
            background: rgba(217, 124, 151, 0.1);
            color: #d97c97;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .service-description {
            color: #6b4a4a;
            line-height: 1.5;
            margin-bottom: 20px;
            opacity: 0.8;
        }
        .service-meta {
            display: flex;
            justify-content: space-between;
            color: #6b4a4a;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .service-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-active {
            background: rgba(194, 221, 128, 0.2);
            color: #8ba85c;
        }
        .status-inactive {
            background: rgba(108, 117, 125, 0.2);
            color: #6c757d;
        }
        .form-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 20px rgba(217, 124, 151, 0.1);
            margin-bottom: 40px;
            border: 1px solid rgba(217, 124, 151, 0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #6b4a4a;
            font-weight: 500;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(217, 124, 151, 0.3);
            border-radius: 8px;
            font-size: 14px;
            color: #6b4a4a;
            background: white;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #d97c97;
            box-shadow: 0 0 0 3px rgba(217, 124, 151, 0.1);
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #d97c97;
        }
        .logout-btn { 
            background: #d97c97; 
            color: white; 
            padding: 8px 20px; 
            border-radius: 8px; 
            text-decoration: none;
            margin-left: 15px;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            background: #c26a86;
            transform: translateY(-1px);
        }
        .back-btn {
            color: #d97c97;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 500;
        }
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #6b4a4a;
            background: white;
            border-radius: 12px;
            border: 2px dashed rgba(217, 124, 151, 0.3);
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div>
            <a href="../index.php" class="back-btn">← На главную сайта</a>
            <a href="dashboard.php" class="back-btn">← Панель управления</a>
            <h1 style="display: inline;">Управление услугами</h1>
        </div>
        <div>
            <span style="color: #6b4a4a;">Администратор: <strong><?php echo $_SESSION['user_name']; ?></strong></span>
            <a href="?logout=1" class="logout-btn">Выйти</a>
        </div>
    </div>
    
    <div class="admin-nav">
        <a href="dashboard.php">Дашборд</a>
        <a href="appointments.php">Записи</a>
        <!-- <a href="users.php">👥 Клиенты</a> -->
        <a href="services.php" class="active"> Услуги</a>
        <!-- <a href="portfolio.php">🖼️ Портфолио</a> -->
    </div>
    
    <div class="dashboard">
        <!-- Сообщения -->
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="page-header">
            <h2>Список услуг</h2>
            <button class="btn btn-primary" onclick="openAddForm()">
                 Добавить услугу
            </button>
        </div>
        
        <!-- Форма добавления/редактирования услуги -->
        <div class="form-container" id="serviceFormContainer" style="display: none;">
            <h3 style="color: #d97c97; margin-bottom: 25px;" id="formTitle">Добавить новую услугу</h3>
            <form method="POST" id="serviceForm">
                <input type="hidden" name="action" id="formAction" value="add_service">
                <input type="hidden" name="id" id="serviceId" value="">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Название услуги *</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="price">Цена (₽) *</label>
                        <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Категория</label>
                        <select id="category" name="category" class="form-control">
                            <?php foreach ($categories as $key => $label): ?>
                                <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="duration">Длительность (минут)</label>
                        <input type="number" id="duration" name="duration" class="form-control" min="5" max="300" value="60">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Описание услуги</label>
                    <textarea id="description" name="description" class="form-control" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <div class="checkbox-group">
                        <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                        <label for="is_active">Услуга активна и доступна для записи</label>
                    </div>
                </div>
                
                <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 25px;">
                    <button type="button" class="btn btn-secondary" onclick="closeForm()">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить услугу</button>
                </div>
            </form>
        </div>
        
        <!-- Список услуг -->
        <?php if (empty($services)): ?>
            <div class="no-data">
                <p style="font-size: 18px; margin-bottom: 10px;">Услуг пока нет</p>
                <p style="opacity: 0.7; margin-bottom: 20px;">Добавьте первую услугу, чтобы она отображалась на сайте</p>
                <button class="btn btn-primary" onclick="openAddForm()">➕ Добавить первую услугу</button>
            </div>
        <?php else: ?>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <div class="service-card">
                        <div class="service-header">
                            <div class="service-name"><?php echo htmlspecialchars($service['name']); ?></div>
                            <div class="service-price"><?php echo number_format($service['price'], 0, '', ' '); ?> ₽</div>
                        </div>
                        
                        <div class="service-category"><?php echo $categories[$service['category']] ?? $service['category']; ?></div>
                        
                        <?php if (!empty($service['description'])): ?>
                            <div class="service-description">
                                <?php echo nl2br(htmlspecialchars($service['description'])); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="service-meta">
                            <span>⏱️ <?php echo $service['duration']; ?> мин</span>
                            <span class="status-badge <?php echo $service['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo $service['is_active'] ? 'Активна' : 'Неактивна'; ?>
                            </span>
                        </div>
                        
                        <div class="service-actions">
                            <button class="btn btn-secondary btn-small" onclick="editService(<?php echo htmlspecialchars(json_encode($service)); ?>)">
                                ✏️ Редактировать
                            </button>
                            <form method="POST" style="display: inline;" onsubmit="return confirmDelete()">
                                <input type="hidden" name="action" value="delete_service">
                                <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-small">🗑️ Удалить</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Модальное окно подтверждения удаления -->
    <div class="modal" id="confirmModal">
        <div class="modal-content">
            <h3 style="color: #d97c97; margin-bottom: 20px;">Подтверждение удаления</h3>
            <p>Вы уверены, что хотите удалить эту услугу?</p>
            <p style="font-size: 14px; opacity: 0.7; margin: 10px 0;">Это действие нельзя отменить.</p>
            <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 25px;">
                <button class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                <button class="btn btn-danger" onclick="confirmDeleteAction()">Удалить</button>
            </div>
        </div>
    </div>
    
    <script>
    let serviceToDelete = null;
    
    function openAddForm() {
        document.getElementById('serviceFormContainer').style.display = 'block';
        document.getElementById('formTitle').textContent = 'Добавить новую услугу';
        document.getElementById('formAction').value = 'add_service';
        document.getElementById('serviceId').value = '';
        document.getElementById('serviceForm').reset();
        document.getElementById('is_active').checked = true;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function closeForm() {
        document.getElementById('serviceFormContainer').style.display = 'none';
    }
    
    function editService(service) {
        document.getElementById('serviceFormContainer').style.display = 'block';
        document.getElementById('formTitle').textContent = 'Редактировать услугу';
        document.getElementById('formAction').value = 'update_service';
        document.getElementById('serviceId').value = service.id;
        document.getElementById('name').value = service.name;
        document.getElementById('description').value = service.description || '';
        document.getElementById('price').value = service.price;
        document.getElementById('category').value = service.category;
        document.getElementById('duration').value = service.duration;
        document.getElementById('is_active').checked = service.is_active == 1;
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function confirmDelete() {
        if (confirm('Вы уверены, что хотите удалить эту услугу?\nЭто действие нельзя отменить.')) {
            return true;
        }
        return false;
    }
    
    // Для будущих расширений
    function openModal() {
        document.getElementById('confirmModal').style.display = 'flex';
    }
    
    function closeModal() {
        document.getElementById('confirmModal').style.display = 'none';
        serviceToDelete = null;
    }
    
    function confirmDeleteAction() {
        if (serviceToDelete) {
            serviceToDelete.submit();
        }
    }
    
    // Автоматически скрываем сообщения через 5 секунд
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.style.display = 'none', 500);
        });
    }, 5000);
    </script>
</body>
</html>