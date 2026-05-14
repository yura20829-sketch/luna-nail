<?php
// manicure.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isset($_GET['logout'])) {
    logout(); // Просто вызываем функцию
}

// ДОБАВЬТЕ ЭТУ СТРОЧКУ:
$auth = checkAuth();
$isLoggedIn = $auth['isLoggedIn'];
$userName = $auth['userName'];
$isAdmin = $auth['isAdmin']; // ← ЭТО ВАЖНО!
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Маникюр — Luna Nail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f9f2f4;
            color: #fff;
        }

        /* HEADER */
        header {
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header nav a {
            margin-right: 20px;
            text-decoration: none;
            color: #d38ca3;
            font-size: 14px;
        }

        .login {
            background: #C2DD80;
            color: #fff;
            padding: 12px 28px;
            border-radius: 12px;
            font-size: 16px;
            text-decoration: none;
        }

        /* PRICE LIST */
        .price-section {
            padding: 40px;
        }

        .price-item {
            background: #f2a6b8;
            border-radius: 30px;
            padding: 20px 30px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
        }

        .price-item.dark {
            background: #d97c97;
        }

        /* FOOTER */
        footer {
            background: #d97c97;
            text-align: center;
            padding: 50px 20px;
        }
        
        /* НОВЫЕ СТИЛИ ДЛЯ АВТОРИЗАЦИИ */
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 500;
            font-style: italic;
            color: #d38ca3;
            text-decoration: none;
            margin-right: 30px;
            white-space: nowrap;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-greeting {
            color: #d38ca3;
        }
        
        .logout-btn {
            color: #fff;
            background: #d97c97;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        
        /* ===== MODAL ===== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
        }
        
        .modal {
            background: linear-gradient(rgba(209, 255, 109, 0.805), rgba(220, 238, 182, 0.5));
            padding: 40px 45px;
            border-radius: 14px;
            width: 420px;
            text-align: center;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .modal h2 {
            font-family: serif;
            font-size: 32px;
            color: #fff;
            margin-bottom: 30px;
        }
        
        .modal h2 span {
            display: block;
            font-size: 16px;
            margin-top: 5px;
        }
        
        .modal input {
            width: 100%;
            padding: 16px;
            border-radius: 15px;
            border: none;
            margin-bottom: 18px;
            background: #f2a6b8;
            color: #fff;
            font-size: 14px;
        }
        
        .modal input::placeholder {
            color: #fff;
        }
        
        .modal-text {
            font-size: 13px;
            color: #fff;
            margin-bottom: 25px;
        }
        
        .modal-text span {
            text-decoration: underline;
            cursor: pointer;
        }
        
        .modal-btn {
            background: #C2DD80;
            border: none;
            padding: 16px 40px;
            border-radius: 10px;
            font-size: 20px;
            color: #fff;
            cursor: pointer;
        }
        
        .hidden {
            display: none;
        }
        
        .consent {
            text-align: left;
            margin-bottom: 25px;
            font-size: 13px;
            color: #fff;
        }
        
        .consent label {
            display: flex;
            gap: 10px;
            cursor: pointer;
            line-height: 1.4;
        }
        
        .consent input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #C2DD80;
            cursor: pointer;
            margin-top: 2px;
        }
        
        .consent a {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- ВАЖНО: header с PHP проверкой авторизации -->
<header>
    
    <nav>
        <a href="index.php" class="logo">Luna Nail</a>
        <a href="index.php">Главная</a>
        <a href="manicure.php" style="color: #C2DD80;">Маникюр</a>
        <a href="pedicure.php">Педикюр</a>
        <a href="index.php#portfolio">Портфолио</a>
        <a href="index.php#contacts">Контакты</a>
        
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="admin/dashboard.php" style="color: #C2DD80; font-weight: bold; margin-left: 20px;">
                ⚙️ Админ-панель
            </a>
        <?php endif; ?>
    </nav>
    
    <?php if ($isLoggedIn): ?>
        <div class="user-menu" style="display: flex; align-items: center; gap: 15px;">
            <span class="user-greeting" style="color: #d38ca3;">
                <?php if ($isAdmin): ?>
                    👑 Админ: <?php echo htmlspecialchars($userName); ?>
                <?php else: ?>
                    Привет, <?php echo htmlspecialchars($userName); ?>!
                <?php endif; ?>
            </span>
           <a href="booking.php" class="login">ЗАПИСАТЬСЯ</a>
            <a href="?logout=1" class="logout-btn" style="color: #fff; background: #d97c97; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 14px;">Выйти</a>
        </div>
    <?php else: ?>
        <a href="index.php" class="login">← На главную</a>
    <?php endif; ?>

</header>

<section class="price-section">
    <div class="price-item">Маникюр комбинированный + покрытие гель-лак <span>1800₽</span></div>
    <div class="price-item dark">Маникюр комбинированный <span>1100₽</span></div>
    <div class="price-item">Наращивание ногтей <span>3050₽</span></div>
    <div class="price-item dark">Наращивание ногтей (длина макси) <span>3300₽</span></div>
    <div class="price-item">Роспись, сложная геометрия (1 ноготь) <span>150₽</span></div>
    <div class="price-item dark">Снятие гель-лака <span>300₽</span></div>
    <div class="price-item">Средний дизайн (все ногти) <span>1000₽</span></div>
    <div class="price-item dark">Френч, лунки, втирка (все ногти) <span>400₽</span></div>
    
    <?php if ($isLoggedIn): ?>
    <!-- Кнопка записи только для авторизованных -->
    <div style="text-align: center; margin-top: 40px;">
        <a href="booking.php" class="login" style="display: inline-block;">ЗАПИСАТЬСЯ НА МАНИКЮР</a>
    </div>
    <?php endif; ?>
</section>

<footer>
    <p style="font-size:28px;">+ 7 (905) 123-45-67</p>
    <p>Единый номер телефона</p>
    <p>Каждый день с 10:00-22:00</p>
    <br>
    <p>Почта: lunanail@mail.ru</p>
    <p>Telegram: @lunanail</p>
</footer>

<!-- Модальное окно ВХОДА/РЕГИСТРАЦИИ -->
<div class="modal-overlay" id="modalOverlay">
    <!-- Окно ВХОДА -->
    <div class="modal" id="loginModal">
        <h2>Luna Nail <span>Октябрьская революция 23Б</span></h2>
        <input type="text" id="loginName" placeholder="Введите ваше имя">
        <input type="text" id="loginLogin" placeholder="Введите логин">
        <input type="password" id="loginPassword" placeholder="Введите пароль">
        <p class="modal-text">
            Нет аккаунта?
            <span id="openRegister">Зарегистрируйтесь</span>
            чтобы получить возможность записаться на приём.
        </p>
        <button class="modal-btn" id="loginBtn">ВОЙТИ</button>
    </div>

    <!-- Окно РЕГИСТРАЦИИ -->
    <div class="modal hidden" id="registerModal">
        <h2>Luna Nail <span>Октябрьская революция 23Б</span></h2>
        <input type="text" id="regName" placeholder="Введите ваше имя">
        <input type="text" id="regLogin" placeholder="Введите логин">
        <input type="password" id="regPassword" placeholder="Введите пароль">
        <input type="password" id="regPasswordConfirm" placeholder="Подтвердите пароль">
        <div class="consent">
            <label>
                <input type="checkbox" id="regConsent">
                <span>
                    Продолжая, вы соглашаетесь с
                    <a href="#" target="_blank">политикой обработки персональных данных</a>
                </span>
            </label>
        </div>
        <button class="modal-btn" id="registerBtn">ЗАРЕГЕСТРИРОВАТЬСЯ</button>
    </div>
</div>

<script>
// JavaScript для работы модального окна и AJAX
document.addEventListener('DOMContentLoaded', function () {
    // ===== МОДАЛЬНОЕ ОКНО =====
    var overlay = document.getElementById('modalOverlay');
    if (!overlay) return;

    var loginModal = document.getElementById('loginModal');
    var registerModal = document.getElementById('registerModal');

    // Открытие модального окна при клике на "ВОЙТИ"
    var loginButtons = document.querySelectorAll('.modal-trigger, .login');
    loginButtons.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            // Если кнопка ведет на booking.php - пропускаем переход
            if (href && href.includes('booking.php')) {
                return; // Разрешаем нормальный переход
            }
            
            // Для всех остальных кнопок - показываем модальное окно
            e.preventDefault();
            overlay.style.display = 'flex';
            if (loginModal) loginModal.style.display = 'block';
            if (registerModal) registerModal.style.display = 'none';
        });
    });

    // Закрытие при клике на фон
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) {
            overlay.style.display = 'none';
        }
    });

    // Переключение между входом и регистрацией
    var openRegister = document.getElementById('openRegister');
    if (openRegister) {
        openRegister.addEventListener('click', function () {
            if (loginModal) loginModal.style.display = 'none';
            if (registerModal) registerModal.style.display = 'block';
        });
    }

    // ===== AJAX РЕГИСТРАЦИЯ =====
    const registerBtn = document.getElementById('registerBtn');
    if (registerBtn) {
        registerBtn.addEventListener('click', async function () {
            const name = document.getElementById('regName').value;
            const login = document.getElementById('regLogin').value;
            const password = document.getElementById('regPassword').value;
            const confirm = document.getElementById('regPasswordConfirm').value;
            const consent = document.getElementById('regConsent').checked;
            
            // Проверка
            if (!name || !login || !password || !confirm) {
                alert('Заполните все поля');
                return;
            }
            
            if (password !== confirm) {
                alert('Пароли не совпадают');
                return;
            }
            
            if (!consent) {
                alert('Необходимо согласие на обработку данных');
                return;
            }
            
            try {
                // Отправляем данные на сервер
                const response = await fetch('/luna_nail/api/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        name, login, password, confirm, consent
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Регистрация успешна!');
                    location.reload(); // Перезагружаем страницу
                } else {
                    alert('Ошибка: ' + result.message);
                }
            } catch (error) {
                console.error('Ошибка:', error);
                alert('Ошибка соединения с сервером');
            }
        });
    }
    
    // ===== AJAX ВХОД =====
    const loginBtn = document.getElementById('loginBtn');
    if (loginBtn) {
        loginBtn.addEventListener('click', async function () {
            const login = document.getElementById('loginLogin').value;
            const password = document.getElementById('loginPassword').value;
            
            if (!login || !password) {
                alert('Заполните все поля');
                return;
            }
            
            try {
                const response = await fetch('/luna_nail/api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        login, password
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Вход выполнен!');
                    location.reload();
                } else {
                    alert('Ошибка: ' + result.message);
                }
            } catch (error) {
                console.error('Ошибка:', error);
                alert('Ошибка соединения с сервером');
            }
        });
    }
});
</script>
</body>
</html>