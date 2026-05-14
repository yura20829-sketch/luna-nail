<?php
// booking.php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Проверяем авторизацию
$auth = checkAuth();
if (!$auth['isLoggedIn']) {
    // Если не авторизован - перенаправляем на главную
    header('Location: index.php');
    exit;
}

$userName = $auth['userName'];
$isAdmin = $auth['isAdmin'];

// Обработка выхода
if (isset($_GET['logout'])) {
    logout();
}

// Предустановленные временные слоты (можно позже вынести в БД)
$timeSlots = [
    '10:00', '10:30', '11:00', '11:30', '12:00', '12:30',
    '13:00', '13:30', '14:00', '14:30', '15:00', '15:30',
    '16:00', '16:30', '17:00', '17:30', '18:00', '18:30',
    '19:00', '19:30', '20:00', '20:30', '21:00'
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Запись на процедуру - Luna Nail</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f2f4;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ХЕДЕР */
        .booking-header {
            background: #f9f2f4;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #d97c97;
        }

        .booking-header nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #d38ca3;
            font-size: 14px;
        }

        .booking-header .logo {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 500;
            font-style: italic;
            color: #d38ca3;
            text-decoration: none;
            margin-right: 20px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-greeting {
            color: #d38ca3;
            font-size: 14px;
        }

        .logout-btn {
            color: #fff;
            background: #d97c97;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
        }

        .main-content {
            flex: 1;
            text-align: center;
            padding: 20px 15px;
        }

        .page-logo {
            font-family: Georgia, cursive;
            color: #e6a3b4;
            font-weight: normal;
            font-size: 32px;
            margin: 20px 0;
        }

        .card {
            background: #f1a7b8;
            width: 100%;
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .salon-info {
            text-align: left;
            margin-bottom: 20px;
            font-size: 14px;
            color: #fff;
        }

        .salon-info strong {
            font-size: 18px;
            color: #fff;
        }

        .select-btn {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
            font-size: 16px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .select-btn:hover {
            background: rgba(255,255,255,0.15);
        }

        .select-btn span {
            transition: transform 0.3s;
        }

        .select-btn.active span {
            transform: rotate(90deg);
        }

        .hidden-block {
            display: none;
            background: rgba(255,255,255,0.15);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: left;
            color: #fff;
        }

        .hidden-block label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .hidden-block label:hover {
            background: rgba(255,255,255,0.1);
        }

        .hidden-block input[type="radio"],
        .hidden-block input[type="checkbox"] {
            margin-right: 10px;
            accent-color: #fff;
        }

        .hidden-block input[type="date"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.1);
            border-radius: 6px;
            color: #fff;
            margin-bottom: 15px;
        }

        .hidden-block input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        .time-slots {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 10px;
        }

        .time-slot {
            padding: 8px 5px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .time-slot:hover {
            background: rgba(255,255,255,0.2);
        }

        .time-slot.selected {
            background: #fff;
            color: #d97891;
            font-weight: bold;
        }

        .time-slot.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            background: rgba(255,255,255,0.05);
        }

        .book-btn {
            width: 100%;
            padding: 16px;
            background: #fff;
            color: #d97891;
            border: none;
            border-radius: 14px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .book-btn:hover {
            background: #fce7ec;
            transform: translateY(-2px);
        }

        footer {
    background: #d97891;
    padding: 25px 15px;
    margin-top: 40px;
    color: #fff;
    text-align: center; /* Добавлено центрирование текста */
}

.phone {
    font-size: 26px;
    margin-bottom: 10px;
}

.footer-text {
    font-size: 13px;
    margin-bottom: 8px;
    line-height: 1.5;
}

        /* Мобильная адаптация */
        @media (max-width: 768px) {
            .booking-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .booking-header nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            
            .user-menu {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .card {
                margin: 15px auto;
                padding: 15px;
                max-width: 95%;
            }
            
            .page-logo {
                font-size: 28px;
                margin: 15px 0;
            }
            
            .time-slots {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>

    <!-- ХЕДЕР С НАВИГАЦИЕЙ -->
    <div class="booking-header">
        <nav>
            <a href="index.php" class="logo">Luna Nail</a>
            <a href="index.php">Главная</a>
            <a href="manicure.php">Маникюр</a>
            <a href="pedicure.php">Педикюр</a>
            <a href="index.php#portfolio">Портфолио</a>
            <a href="index.php#contacts">Контакты</a>
            
            <?php if ($isAdmin): ?>
                <a href="admin/dashboard.php" style="color: #C2DD80; font-weight: bold; margin-left: 10px;">
                    ⚙️ Админ
                </a>
            <?php endif; ?>
        </nav>
        
        <div class="user-menu">
            <span class="user-greeting">
                <?php if ($isAdmin): ?>
                    👑 <?php echo htmlspecialchars($userName); ?>
                <?php else: ?>
                    Привет, <?php echo htmlspecialchars($userName); ?>!
                <?php endif; ?>
            </span>
            <a href="?logout=1" class="logout-btn">Выйти</a>
        </div>
    </div>

    <!-- ОСНОВНОЕ СОДЕРЖИМОЕ -->
    <div class="main-content">
        <h1 class="page-logo">Luna Nail</h1>

        <div class="card">
            <div class="salon-info">
                <strong>Luna Nail</strong><br>
                Октябрьской революции 23А
            </div>

            <button class="select-btn" onclick="toggleBlock('masters')">
                Выбрать специалиста <span>▶</span>
            </button>
            <div class="hidden-block" id="masters"></div>

            <button class="select-btn" onclick="toggleBlock('datetime')">
                Выбрать дату и время <span>▶</span>
            </button>
            <div class="hidden-block" id="datetime">
                <label>
                    Дата:<br>
                    <input type="date" id="date" min="<?php echo date('Y-m-d'); ?>" required>
                </label>
                <div id="time-container">
                    <p style="margin: 10px 0 5px 0;">Выберите время:</p>
                    <div class="time-slots" id="time-slots">
                        <!-- Временные слоты будут загружены через JavaScript -->
                    </div>
                </div>
            </div>

            <button class="select-btn" onclick="toggleBlock('services')">
                Выбрать услуги <span>▶</span>
            </button>
            <div class="hidden-block" id="services"></div>

            <!-- КНОПКА ЗАПИСИ -->
            <button class="book-btn" onclick="book()">
                Записаться
            </button>
        </div>
    </div>

    <footer>
        <div class="phone">+ 7 (905) 123-45-67</div>
        <div class="footer-text">
            Единый номер телефона<br>
            Каждый день с 10:00–22:00
        </div>
        <div class="footer-text">
            Почта: lunanail@mail.ru<br>
            Телеграм: @lunanail
        </div>
    </footer>

    <script>
        // Предустановленные временные слоты из PHP
        const availableTimeSlots = <?php echo json_encode($timeSlots); ?>;
        let selectedTime = null;
        let selectedDate = null;
        let selectedMaster = null;
        let selectedServices = [];

        function toggleBlock(id) {
            const block = document.getElementById(id);
            const button = event.currentTarget;
            
            if (block.style.display === "block") {
                block.style.display = "none";
                button.classList.remove('active');
            } else {
                // Скрываем все другие блоки
                document.querySelectorAll('.hidden-block').forEach(b => {
                    b.style.display = "none";
                });
                document.querySelectorAll('.select-btn').forEach(b => {
                    b.classList.remove('active');
                });
                
                // Показываем выбранный блок
                block.style.display = "block";
                button.classList.add('active');
                
                // Если открыли блок времени, обновляем слоты
                if (id === 'datetime') {
                    updateTimeSlots();
                }
            }
        }

        /* ===== СПЕЦИАЛИСТЫ ===== */
        const masters = [
            "Анна (опыт 5 лет, ★★★★★)",
            "Мария (опыт 4 года, ★★★★☆)",
            "Екатерина (опыт 6 лет, ★★★★★)",
            "Ольга (опыт 3 года, ★★★★☆)",
            "Алина (опыт 4 года, ★★★★★)",
            "Виктория (опыт 2 года, ★★★☆☆)",
            "Юлия (опыт 5 лет, ★★★★★)",
            "Ксения (опыт 3 года, ★★★★☆)",
            "Дарья (опыт 4 года, ★★★★★)",
            "Полина (опыт 2 года, ★★★☆☆)"
        ];

        const mastersBlock = document.getElementById("masters");
        masters.forEach((master, index) => {
            mastersBlock.innerHTML += `
                <label>
                    <input type="radio" name="master" value="${master}" data-index="${index}" onchange="selectMaster(${index})">
                    ${master}
                </label>
            `;
        });

        function selectMaster(index) {
            selectedMaster = masters[index];
        }

        /* ===== ДАТА И ВРЕМЯ ===== */
        document.getElementById('date').addEventListener('change', function() {
            selectedDate = this.value;
            updateTimeSlots();
        });

        function updateTimeSlots() {
            const dateInput = document.getElementById('date');
            const timeSlotsContainer = document.getElementById('time-slots');
            
            if (!dateInput.value) {
                timeSlotsContainer.innerHTML = '<p style="grid-column: 1/-1; text-align: center;">Пожалуйста, выберите дату сначала</p>';
                return;
            }
            
            // Проверяем, не является ли дата прошедшей
            const selectedDate = new Date(dateInput.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                timeSlotsContainer.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #ffcccc;">Нельзя выбрать прошедшую дату</p>';
                return;
            }
            
            // Проверяем, является ли дата сегодняшней
            const isToday = selectedDate.getTime() === today.getTime();
            
            let slotsHTML = '';
            const now = new Date();
            const currentHour = now.getHours();
            const currentMinute = now.getMinutes();
            
            availableTimeSlots.forEach(slot => {
                const [hour, minute] = slot.split(':').map(Number);
                let isDisabled = false;
                
                // Если сегодняшний день, отключаем прошедшее время
                if (isToday) {
                    if (hour < currentHour || (hour === currentHour && minute <= currentMinute)) {
                        isDisabled = true;
                    }
                }
                
                // Случайно отключаем некоторые слоты для имитации занятости
                // В реальном приложении здесь будет проверка с базой данных
                if (Math.random() > 0.7) {
                    isDisabled = true;
                }
                
                const slotClass = `time-slot ${isDisabled ? 'disabled' : ''} ${selectedTime === slot ? 'selected' : ''}`;
                
                if (!isDisabled) {
                    slotsHTML += `<div class="${slotClass}" onclick="selectTime('${slot}')">${slot}</div>`;
                } else {
                    slotsHTML += `<div class="${slotClass}">${slot}</div>`;
                }
            });
            
            timeSlotsContainer.innerHTML = slotsHTML;
        }

        function selectTime(time) {
            selectedTime = time;
            
            // Убираем выделение со всех слотов
            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.classList.remove('selected');
            });
            
            // Добавляем выделение выбранному слоту
            event.currentTarget.classList.add('selected');
        }

        /* ===== УСЛУГИ ===== */
        const services = [
            {name: "Маникюр комбинированный + покрытие", price: "1800 ₽"},
            {name: "Педикюр с покрытием", price: "2200 ₽"},
            {name: "Наращивание ногтей", price: "3000 ₽"},
            {name: "Дизайн ногтей", price: "500 ₽"},
            {name: "Снятие покрытия", price: "400 ₽"},
            {name: "Маникюр комбинированный", price: "1100 ₽"},
            {name: "Роспись, сложная геометрия (1 ноготь)", price: "150 ₽"},
            {name: "Средний дизайн (все ногти)", price: "1000 ₽"},
            {name: "Френч, лунки, втирка (все ногти)", price: "400 ₽"}
        ];

        const servicesBlock = document.getElementById("services");
        services.forEach((service, index) => {
            servicesBlock.innerHTML += `
                <label>
                    <input type="checkbox" value="${service.name}" data-price="${service.price}" onchange="updateServices(${index})">
                    ${service.name} <strong style="float: right;">${service.price}</strong>
                </label>
            `;
        });

        function updateServices(index) {
            const checkbox = document.querySelectorAll('#services input[type="checkbox"]')[index];
            const service = services[index];
            
            if (checkbox.checked) {
                selectedServices.push({
                    name: service.name,
                    price: service.price
                });
            } else {
                selectedServices = selectedServices.filter(s => s.name !== service.name);
            }
        }

        /* ===== ЗАПИСЬ ===== */
        function book() {
    // Получаем выбранного специалиста
    const masterRadio = document.querySelector('input[name="master"]:checked');
    if (masterRadio) {
        selectedMaster = masterRadio.value;
    }

    // Проверяем заполнение всех полей
    if (!selectedMaster) {
        alert("Пожалуйста, выберите специалиста");
        toggleBlock('masters');
        return;
    }

    if (!selectedDate) {
        alert("Пожалуйста, выберите дату");
        toggleBlock('datetime');
        return;
    }

    if (!selectedTime) {
        alert("Пожалуйста, выберите время");
        toggleBlock('datetime');
        return;
    }

    if (selectedServices.length === 0) {
        alert("Пожалуйста, выберите хотя бы одну услугу");
        toggleBlock('services');
        return;
    }

    // Рассчитываем общую стоимость
    let totalPrice = 0;
    selectedServices.forEach(service => {
        const priceMatch = service.price.match(/(\d+)\s*₽/);
        if (priceMatch) {
            totalPrice += parseInt(priceMatch[1]);
        }
    });

    // Форматируем дату для сообщения
    const dateObj = new Date(selectedDate);
    const formattedDate = dateObj.toLocaleDateString('ru-RU', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    // AJAX запрос для сохранения записи
    fetch('api/save_appointment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            specialist_name: selectedMaster.split(' ')[0],
            appointment_date: selectedDate,
            appointment_time: selectedTime,
            services: selectedServices,
            total_price: totalPrice
        })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            const message = `✅ Запись успешно создана!\n\n` +
                          `👩‍⚕️ Специалист: ${selectedMaster.split(' ')[0]}\n` +
                          `📅 Дата: ${formattedDate}\n` +
                          `⏰ Время: ${selectedTime}\n` +
                          `💅 Услуги:\n${selectedServices.map(s => `   • ${s.name} - ${s.price}`).join('\n')}\n\n` +
                          `💰 Общая стоимость: ${totalPrice} ₽\n\n` +
                          `📞 С вами свяжутся для подтверждения записи.\n` +
                          `📋 Номер записи: #${result.appointment_id}`;
            
            alert(message);
            
            // Очищаем форму и переходим на главную
            setTimeout(() => {
                window.location.href = 'index.php?booking_success=true';
            }, 3000);
        } else {
            alert('Ошибка при сохранении записи: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        alert('Ошибка соединения с сервером');
    });
}
 console.log('Начинаем сохранение записи...');
    console.log('Данные для отправки:', {
        specialist_name: selectedMaster.split(' ')[0],
        appointment_date: selectedDate,
        appointment_time: selectedTime,
        services: selectedServices,
        total_price: totalPrice
    });

    // AJAX запрос для сохранения записи
    fetch('api/save_appointment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            specialist_name: selectedMaster.split(' ')[0],
            appointment_date: selectedDate,
            appointment_time: selectedTime,
            services: selectedServices,
            total_price: totalPrice
        })
    })
    .then(response => {
        console.log('Ответ получен, статус:', response.status);
        console.log('Ответ:', response);
        return response.json();
    })
    .then(result => {
        console.log('Результат парсинга JSON:', result);
        if (result.success) {
            // ... успешный код ...
        } else {
            alert('Ошибка при сохранении записи: ' + result.message);
        }
    })
    .catch(error => {
        console.error('Полная ошибка:', error);
        console.error('Текст ошибки:', error.message);
        alert('Ошибка соединения с сервером. Проверьте консоль (F12).');
    });
console.log('Данные для отправки:', {
        specialist_name: selectedMaster.split(' ')[0],
        appointment_date: selectedDate,
        appointment_time: selectedTime,
        services: selectedServices,
        total_price: totalPrice,
        user_id: 'from session' // не отправляем, берется из сессии
    });

    fetch('api/save_appointment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            specialist_name: selectedMaster.split(' ')[0],
            appointment_date: selectedDate,
            appointment_time: selectedTime,
            services: selectedServices,
            total_price: totalPrice
        })
    })
    .then(response => {
        console.log('Ответ сервера (сырой):', response);
        return response.text(); // Сначала читаем как текст
    })
    .then(text => {
        console.log('Ответ сервера (текст):', text);
        try {
            const result = JSON.parse(text);
            console.log('Ответ сервера (JSON):', result);
            
            if (result.success) {
                alert('✅ Запись успешно сохранена! ID: #' + result.appointment_id);
                // ... остальной код успеха ...
            } else {
                alert('❌ Ошибка: ' + result.message + '\n\nДетали в консоли (F12)');
            }
        } catch (e) {
            console.error('Ошибка парсинга JSON:', e);
            console.error('Полученный текст:', text);
            alert('❌ Ошибка формата ответа. Проверьте консоль.');
        }
    })
    .catch(error => {
        console.error('Ошибка сети:', error);
        alert('❌ Ошибка соединения: ' + error.message);
    });

    </script>
</body>
</html>