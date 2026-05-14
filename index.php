<?php
// index.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Обработка выхода
if (isset($_GET['logout'])) {
    logout();
}

$auth = checkAuth();
$isLoggedIn = $auth['isLoggedIn'];
$userName = $auth['userName'];
$isAdmin = $auth['isAdmin'];

// ===== ПОЛУЧЕНИЕ ЗАПИСЕЙ ПОЛЬЗОВАТЕЛЯ =====
$userAppointments = [];
if ($isLoggedIn && !$isAdmin) {
    // Получаем ID пользователя из сессии
    $userId = $_SESSION['user_id'] ?? null;
    
    if ($userId) {
        try {
            // Получаем подключение к БД через вашу функцию
            $db = getDB();
            
            $stmt = $db->prepare("
                SELECT id, appointment_date, appointment_time, services, total_price, status, specialist_name, created_at 
                FROM appointments 
                WHERE user_id = ? 
                ORDER BY appointment_date DESC, appointment_time DESC
                LIMIT 5
            ");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $userAppointments = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } catch (Exception $e) {
            error_log("Ошибка получения записей: " . $e->getMessage());
            $userAppointments = [];
        }
    }
}

$pageTitle = "Luna Nail - сияние ваших ногтей!";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Luna Nail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f9f2f4;
            color: #6b4a4a;
        }

        /* ===== HEADER ===== */
        header {
            background: #f9f2f4;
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

        header .login {
    background: #C2DD80;
    color: #fff;
    padding: 12px 28px;          /* больше */
    border-radius: 12px;         /* менее круглая */
    text-decoration: none;
    font-size: 16px;             /* крупнее текст */
    font-weight: 500;
    cursor: pointer;
}

        /* ===== HERO ===== */
        .hero {
            background: #d97c97;
            padding: 40px;
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .hero img {
            width: 40%;
            border-radius: 10px;
        }

        .hero-text {
            color: #fff;
        }

        .hero-text h1 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .hero-text p {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .hero-buttons a {
    display: inline-block;
    background: #ffffff;
    color: #d97c97;
    padding: 16px 36px;
    border-radius: 35px;
    margin-right: 20px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
}

        /* ===== SECTIONS ===== */
        section {
            padding: 60px 40px;
        }

        h2 {
            color: #d38ca3;
            margin-bottom: 30px;
            font-size: 24px;
        }

        /* ===== ACTIONS ===== */
        .actions {
            background: #f2a6b8;
            border-radius: 20px;
            padding: 30px;
            display: flex;
            gap: 30px;
        }

        .action-card {
            background: rgba(255,255,255,0.3);
            border-radius: 15px;
            padding: 40px;
            flex: 1;
            color: #fff;
            font-size: 18px;
            text-align: center;
        }

        /* ===== SERVICES ===== */
        .services {
            background: #d97c97;
            border-radius: 20px;
            padding: 30px;
            display: flex;
            gap: 30px;
        }

        .service {
            background: rgba(255,255,255,0.3);
            border-radius: 15px;
            padding: 60px;
            flex: 1;
            text-align: center;
            color: #fff;
            font-size: 20px;
        }
        .card-with-image {
    text-decoration: none;
}

     

/* ===== PORTFOLIO ===== */
#portfolio {
    padding: 60px 40px;
}

.portfolio-wrapper {
    position: relative;
    background: #f2a6b8;
    padding: 30px 60px;
    border-radius: 20px;
}

.portfolio-window {
    overflow: hidden;
}

.portfolio-slider {
    display: flex;
    gap: 20px;
    scroll-behavior: smooth;
}

/* ровно 4 фото */
.portfolio-slider img {
    width: calc((100% - 60px) / 4);
    height: 280px;
    object-fit: cover;
    border-radius: 15px;
    flex-shrink: 0;
}

/* arrows */
.arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: #d97c97;
    border: none;
    color: #fff;
    font-size: 28px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
}

.arrow.left {
    left: 15px;
}

.arrow.right {
    right: 15px;
}
/* ===== ACTIONS & SERVICES CARDS ===== */

.card-with-image {
    flex: 1;
    background: transparent;
    padding: 20px;
}

/* контейнер фото */
.image-box {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
}

/* само фото */
.image-box img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-radius: 15px;
    display: block;
}

/* наложение ТОЛЬКО НА ФОТО */
.image-overlay {
    position: absolute;
    inset: 15px; /* отступ от краёв фото */
    background: rgba(217, 124, 151, 0.75);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    font-size: 18px;
    font-weight: 500;
    padding: 20px;
}

        /* ===== FOOTER ===== */
        footer {
            background: #d97c97;
            color: #fff;
            text-align: center;
            padding: 50px 20px;
        }

        footer p {
            margin: 8px 0;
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
    background:
        linear-gradient(
            rgba(209, 255, 109, 0.805),
            rgba(220, 238, 182, 0.5)
        );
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
.logo {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    font-weight: 500;
    font-style: italic;   /* даёт эффект как на логотипе */
    color: #d38ca3;
    text-decoration: none;
    margin-right: 30px;
    white-space: nowrap;
}
/* ===== CONSENT CHECKBOX ===== */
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
/* ===== USER APPOINTMENTS ===== */
.user-appointments {
    background: rgba(217, 124, 151, 0.08); /* Очень легкий фон */
    border-radius: 15px;
    padding: 30px;
    margin: 40px auto;
    max-width: 1200px;
}

.user-appointments h3 {
    color: #d97c97;
    margin-bottom: 25px;
    text-align: left;
    font-size: 24px;
    font-weight: 500;
    padding-bottom: 15px;
    border-bottom: 2px solid rgba(217, 124, 151, 0.2);
}

.appointments-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.appointment-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(217, 124, 151, 0.1);
    transition: all 0.3s ease;
    border: none;
}

.appointment-card:hover {
    box-shadow: 0 8px 20px rgba(217, 124, 151, 0.15);
    transform: translateY(-2px);
}

.appointment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(217, 124, 151, 0.1);
}

.appointment-date {
    font-weight: 600;
    color: #6b4a4a;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.appointment-date::before {
    content: "";
    display: inline-block;
    width: 12px;
    height: 12px;
    background-color: #d97c97;
    border-radius: 50%;
}

.appointment-status {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.status-new {
    background: rgba(217, 124, 151, 0.15);
    color: #d97c97;
}

.status-confirmed {
    background: rgba(194, 221, 128, 0.15);
    color: #8ba85c;
}

.status-cancelled {
    background: rgba(211, 140, 163, 0.15);
    color: #d38ca3;
}

.status-completed {
    background: rgba(242, 166, 184, 0.15);
    color: #f2a6b8;
}

.appointment-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 5px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.detail-label {
    color: #6b4a4a;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.7;
}

.detail-value {
    color: #d97c97;
    font-size: 16px;
    font-weight: 500;
}

.no-appointments {
    text-align: center;
    padding: 50px 20px;
    color: #6b4a4a;
}

.no-appointments p {
    margin-bottom: 15px;
    font-size: 16px;
}

.no-appointments a {
    display: inline-block;
    background: #d97c97;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.3s ease;
}

.no-appointments a:hover {
    background: #c26a86;
}

.appointment-actions {
    margin-top: 20px;
    text-align: right;
    padding-top: 20px;
    border-top: 1px solid rgba(217, 124, 151, 0.1);
}

.cancel-btn {
    background: rgba(217, 124, 151, 0.1);
    color: #d97c97;
    border: 1px solid rgba(217, 124, 151, 0.3);
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.cancel-btn:hover {
    background: rgba(217, 124, 151, 0.2);
    border-color: rgba(217, 124, 151, 0.5);
}

.view-all-link {
    display: inline-block;
    color: #d97c97;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    margin-top: 25px;
    padding: 10px 0;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
}

.view-all-link:hover {
    border-bottom-color: #d97c97;
}

/* Адаптивность */
@media (max-width: 768px) {
    .user-appointments {
        margin: 20px;
        padding: 20px;
    }
    
    .appointment-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .appointment-details {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .appointment-actions {
        text-align: center;
    }
}

    </style>
</head>
<body id="top">

<header>
  
    <nav>
        <a href="index.php" class="logo">Luna Nail</a>
        <a href="index.php">Главная</a>
        <a href="#actions">Акции</a>
        <a href="#services">Услуги</a>
        <a href="#portfolio">Портфолио</a>
        <a href="#contacts">Контакты</a>
        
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
          <a href="booking.php" class="login">ЗАПИСАТЬСЯ</a> <!-- ИЗМЕНИТЬ ЗДЕСЬ -->
            <a href="?logout=1" class="logout-btn" style="color: #fff; background: #d97c97; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 14px;">Выйти</a>
        </div>
    <?php else: ?>
        <a href="#" class="login modal-trigger">ВОЙТИ</a>
    <?php endif; ?>

</header>

<!-- HERO -->
<section class="hero">
    <img src="media/nail1.png" alt="Маникюр">
    <div class="hero-text">
        <h1>Luna Nail – сияние ваших ногтей!</h1>
        <p>
            Наша студия — это место, где встречаются мастерство и вдохновение.
            Мы создаем элегантный и качественный маникюр, который подчеркиваетвашу индивидуальность. Стремимся к тому, чтобы с самого первого
            визита вы почувствовали заботу и увидели преображение, достойное
            комплиментов.
        </p>
        <div class="hero-buttons">
            <?php if ($isLoggedIn): ?>
    <a href="booking.php" class="login">ЗАПИСАТЬСЯ</a>
<?php else: ?>
    <a href="#" class="login modal-trigger">ЗАПИСАТЬСЯ</a>
<?php endif; ?>
            <a href="#">ПОДАРОЧНЫЙ СЕРТИФИКАТ</a>
        </div>
    </div>
</section>
<!-- ===== МОИ ЗАПИСИ (для залогиненных пользователей) ===== -->
<?php if ($isLoggedIn && !$isAdmin): ?>
    <section class="user-appointments">
        <h3>Мои записи</h3>
        
        <?php if (empty($userAppointments)): ?>
            <div class="no-appointments">
                <p>У вас пока нет записей на процедуры.</p>
                <p><a href="booking.php">Записаться на процедуру</a></p>
            </div>
        <?php else: ?>
            <div class="appointments-list">
                <?php foreach ($userAppointments as $appointment): 
                    // Определяем текст статуса
                    $statusText = '';
                    switch($appointment['status']) {
                        case 'new': $statusText = 'Новая'; break;
                        case 'confirmed': $statusText = 'Подтверждена'; break;
                        case 'cancelled': $statusText = 'Отменена'; break;
                        case 'completed': $statusText = 'Выполнена'; break;
                        default: $statusText = ucfirst($appointment['status']);
                    }
                    
                    // Форматируем дату и время
                    $date = date('d.m.Y', strtotime($appointment['appointment_date']));
                    $time = date('H:i', strtotime($appointment['appointment_time']));
                    
                    // Разбираем услуги
                    $services = $appointment['services'] ? explode(',', $appointment['services']) : [];
                ?>
                    <div class="appointment-card">
                        <div class="appointment-header">
                            <div class="appointment-date">
                                <?php echo $date; ?> в <?php echo $time; ?>
                            </div>
                            <div class="appointment-status status-<?php echo $appointment['status']; ?>">
                                <?php echo $statusText; ?>
                            </div>
                        </div>
                        
                        <div class="appointment-details">
                            <?php if (!empty($services)): ?>
                                <div class="detail-item">
                                    <div class="detail-label">Услуги</div>
                                    <div class="detail-value">
                                        <?php 
                                        echo htmlspecialchars(implode(', ', array_slice($services, 0, 3)));
                                        if (count($services) > 3) echo '...';
                                        ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($appointment['specialist_name']): ?>
                                <div class="detail-item">
                                    <div class="detail-label">Специалист</div>
                                    <div class="detail-value"><?php echo htmlspecialchars($appointment['specialist_name']); ?></div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="detail-item">
                                <div class="detail-label">Сумма</div>
                                <div class="detail-value"><?php echo number_format($appointment['total_price'], 0, '', ' '); ?> ₽</div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Дата записи</div>
                                <div class="detail-value"><?php echo date('d.m.Y', strtotime($appointment['created_at'])); ?></div>
                            </div>
                        </div>
                        
                        <?php if ($appointment['status'] == 'new' || $appointment['status'] == 'confirmed'): ?>
                            <div class="appointment-actions">
                                <a href="#" class="cancel-btn" onclick="cancelAppointment(<?php echo $appointment['id']; ?>)">
                                    Отменить запись
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($userAppointments) >= 5): ?>
                <div style="text-align: center; margin-top: 25px;">
                    <a href="my_bookings.php" class="view-all-link">
                        Показать все записи →
                    </a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
<?php endif; ?>

<!-- Секция акций -->
<section id="actions">
<section id="actions">
    <h2>АКЦИИ</h2>

    <div class="actions">
        <div class="card-with-image">
            <div class="image-box">
                <img src="media/nail2 (2).png" alt="">
                <div class="image-overlay">
                    ПРИВЕДИ ДРУГА И<br>ПОЛУЧИ СКИДКУ 10%
                </div>
            </div>
        </div>

        <div class="card-with-image">
            <div class="image-box">
                <img src="media/nail3 (1).png" alt="">
                <div class="image-overlay">
                    СКИДКА НА ПЕРВОЕ<br>ПОСЕЩЕНИЕ 15%
                </div>
            </div>
        </div>
    </div>
</section>
<section id="services">
    <h2>УСЛУГИ</h2>

    <div class="services">
       
            <a href="manicure.php" class="card-with-image"> <!-- ТАК -->
            <div class="image-box">
                <img src="media/nail4.png" alt="">
                <div class="image-overlay">
                    МАНИКЮР
                </div>
            </div>
        </a>

            <a href="pedicure.php" class="card-with-image"> <!-- ТАК -->
            <div class="image-box">
                <img src="media/nail5.png" alt="">
                <div class="image-overlay">
                    ПЕДИКЮР
                </div>
            </div>
        </a>
    </div>
</section>

<section id="portfolio">
    <h2>ПОРТФОЛИО</h2>

    <div class="portfolio-wrapper">
        <button class="arrow left" id="leftBtn">‹</button>

        <div class="portfolio-window" id="portfolioWindow">
            <div class="portfolio-slider">
                <img src="media/nail7 (1).png">
                <img src="media/nail6 (2).png">
                <img src="media/nail9 (1).png">
                <img src="media/nail8(2).png">
                <img src="media/nail10.jpg">
                <img src="media/nail11.jpg">
            </div>
        </div>

        <button class="arrow right" id="rightBtn">›</button>
    </div>
</section>

<!-- FOOTER / CONTACTS -->
<footer id="contacts">
    <p>+ 7 (905) 123-45-67</p>
    <p>Единый номер телефона</p>
    <p>Каждый день с 10:00-22:00</p>
    <br>
    <p>Почта: lunanail@mail.ru</p>
    <p>Telegram: @lunanail</p>
</footer>
<!-- ===== MODAL OVERLAY ===== -->
<div class="modal-overlay" id="modalOverlay">

    <!-- ===== LOGIN MODAL ===== -->
    <div class="modal" id="loginModal">
        <h2>Luna Nail <span>Октябрьская революция 23А</span></h2>

        <input type="text" id="loginName" placeholder="Введите ваше имя">
        <input type="text" id="loginLogin" placeholder="Введите логин">
        <input type="password" id="loginPassword" placeholder="Введите пароль">
    <!-- ДОБАВЬТЕ ЭТОТ БЛОК ПОСЛЕ ПОЛЯ ПАРОЛЯ -->
    <div style="text-align: center; margin: 15px 0;">
        <a href="#" id="adminLoginLink" style="color: #fff; font-size: 12px; text-decoration: underline;">
            Вход для администратора
        </a>
    </div>
        <p class="modal-text">
            Нет аккаунта?
            <span id="openRegister">Зарегистрируйтесь</span>
            чтобы получить возможность записаться на приём.
        </p>

        <button class="modal-btn" id="loginBtn">ВОЙТИ</button>
    </div>

    <!-- ===== REGISTER MODAL ===== -->
    <div class="modal hidden" id="registerModal">
        <h2>Luna Nail <span>Октябрьская революция 23А</span></h2>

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

        <button class="modal-btn" id="registerBtn">ЗАРЕГИСТРИРОВАТЬСЯ</button>
    </div>
    <!-- ===== АДМИН ЛОГИН (скрытый) ===== -->
    <div class="modal hidden" id="adminLoginModal">
        <h2>Вход для администратора <span>Luna Nail</span></h2>
        
        <div style="margin-bottom: 20px; color: #fff; font-size: 14px;">
            Специальный доступ для управления сайтом
        </div>
        
        <input type="text" id="adminLogin" placeholder="Админ логин" value="admin">
        <input type="password" id="adminPassword" placeholder="Админ пароль">
        
        <div style="text-align: center; margin: 15px 0;">
            <a href="#" id="backToUserLogin" style="color: #fff; font-size: 12px; text-decoration: underline;">
                ← Обычный вход для клиентов
            </a>
        </div>
        
        <button class="modal-btn" id="adminLoginBtn">ВОЙТИ В АДМИНКУ</button>
    </div>

</div> <!-- КОНЕЦ modal-overlay -->
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ===== СЛАЙДЕР ПОРТФОЛИО =====
    const windowEl = document.getElementById('portfolioWindow');
    const leftBtn = document.getElementById('leftBtn');
    const rightBtn = document.getElementById('rightBtn');

    if (windowEl && leftBtn && rightBtn) {
        function getScrollAmount() {
            return windowEl.offsetWidth / 4;
        }

        rightBtn.addEventListener('click', function () {
            windowEl.scrollLeft += getScrollAmount();
        });

        leftBtn.addEventListener('click', function () {
            windowEl.scrollLeft -= getScrollAmount();
        });
    }

    // ===== МОДАЛЬНЫЕ ОКНА =====
    var overlay = document.getElementById('modalOverlay');
    var loginModal = document.getElementById('loginModal');
    var registerModal = document.getElementById('registerModal');
    var adminLoginModal = document.getElementById('adminLoginModal');
    
    if (!overlay) return;

    // Обработчик для кнопок .login
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('login')) {
            const href = e.target.getAttribute('href');
            
            // Если это booking.php - разрешаем переход
            if (href === 'booking.php') {
                return; // Разрешаем обычный переход по ссылке
            }
            
            // Все остальные кнопки .login открывают модальное окно
            e.preventDefault();
            if (overlay) overlay.style.display = 'flex';
            if (loginModal) loginModal.style.display = 'block';
            if (registerModal) registerModal.style.display = 'none';
            if (adminLoginModal) adminLoginModal.style.display = 'none';
        }
    });

    // Закрытие при клике на фон
    if (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.style.display = 'none';
            }
        });
    }

    // Переключение между логином и регистрацией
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
                const response = await fetch('api/register.php', {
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
                const response = await fetch('api/login.php', {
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
    
    // ===== АДМИН ВХОД =====
    const adminLoginLink = document.getElementById('adminLoginLink');
    const backToUserLogin = document.getElementById('backToUserLogin');
    const adminLoginBtn = document.getElementById('adminLoginBtn');

    if (adminLoginLink && adminLoginModal) {
        adminLoginLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (loginModal) loginModal.style.display = 'none';
            if (registerModal) registerModal.style.display = 'none';
            if (adminLoginModal) adminLoginModal.style.display = 'block';
        });
    }

    if (backToUserLogin && loginModal) {
        backToUserLogin.addEventListener('click', function(e) {
            e.preventDefault();
            if (adminLoginModal) adminLoginModal.style.display = 'none';
            if (loginModal) loginModal.style.display = 'block';
        });
    }

    if (adminLoginBtn) {
        adminLoginBtn.addEventListener('click', async function() {
            const login = document.getElementById('adminLogin').value;
            const password = document.getElementById('adminPassword').value;
            
            if (!login || !password) {
                alert('Введите логин и пароль');
                return;
            }
            
            // Специальный запрос для админа
            try {
                const response = await fetch('api/admin_login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        login: login,
                        password: password,
                        is_admin: true
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Админ вход выполнен!');
                    window.location.href = 'admin/dashboard.php';
                } else {
                    alert('Ошибка: ' + result.message);
                }
            } catch (error) {
                console.error('Ошибка:', error);
                alert('Ошибка соединения с сервером');
            }
        });
    }
    
    // Уведомление при успешной авторизации
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('login_success')) {
        alert('Авторизация прошла успешно! Теперь вы можете записаться на процедуру.');
    }
});
// ===== ОТМЕНА ЗАПИСИ =====
async function cancelAppointment(appointmentId) {
    if (!confirm('Вы уверены, что хотите отменить эту запись?')) {
        return;
    }
    
    try {
        const response = await fetch('api/cancel_appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                appointment_id: appointmentId
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Запись успешно отменена!');
            location.reload();
        } else {
            alert('Ошибка: ' + result.message);
        }
    } catch (error) {
        console.error('Ошибка:', error);
        alert('Ошибка соединения с сервером');
    }
}
</script>

</body>
</html>