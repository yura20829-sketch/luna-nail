<?php
// admin/index.php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Если уже авторизован как админ - перенаправляем
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header("Location: dashboard.php");
    exit;
}

// Обработка входа
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($login) || empty($password)) {
        $error = 'Введите логин и пароль';
    } else {
        $db = getDB();
        
        // Проверяем есть ли админ
        $stmt = $db->prepare("SELECT id, name, password, role FROM users WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password']) && $user['role'] === 'admin') {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = 'admin';
                header("Location: dashboard.php");
                exit;
            }
        }
        
        // Если админа нет - создаем с дефолтными данными
        if ($login === 'admin' && $password === 'admin123') {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $db->query("INSERT INTO users (name, login, password, role) VALUES ('Администратор', 'admin', '$hashedPassword', 'admin')");
            
            $_SESSION['user_id'] = $db->insert_id;
            $_SESSION['user_name'] = 'Администратор';
            $_SESSION['user_role'] = 'admin';
            header("Location: dashboard.php");
            exit;
        }
        
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход в админку | Luna Nail</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #f9f2f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-box h1 {
            color: #d97c97;
            margin-bottom: 10px;
        }
        .login-box .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .login-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        .login-box button {
            width: 100%;
            padding: 12px;
            background: #C2DD80;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        .error {
            color: red;
            margin-bottom: 15px;
            padding: 10px;
            background: #ffe6e6;
            border-radius: 5px;
        }
        .note {
            color: #666;
            font-size: 13px;
            line-height: 1.5;
        }
        .back-link {
            display: block;
            margin-top: 20px;
            color: #d97c97;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Luna Nail</h1>
        <div class="subtitle">Вход в админ-панель</div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="login" placeholder="Логин" value="admin" required>
            <input type="password" name="password" placeholder="Пароль" value="admin123" required>
            <button type="submit">Войти</button>
        </form>
        
        <div class="note">
            <strong>Данные для входа:</strong><br>
            Логин: <code>admin</code><br>
            Пароль: <code>admin123</code><br>
            <small>Рекомендуется сменить пароль после первого входа</small>
        </div>
        
        <a href="../index.php" class="back-link">← Вернуться на сайт</a>
    </div>
</body>
</html>