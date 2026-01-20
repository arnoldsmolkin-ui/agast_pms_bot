<?php
// --- ЛОГИКА (НЕ МЕНЯЕТ ВИЗУАЛ) ---
$status_file = 'tg_status.txt';
$is_tg_connected = file_exists($status_file);

$user_id = "15760";
$user_login = "info_otelms.com"; 
$bot_username = "agast_pms_bot"; 

$login_param = str_replace('.', '_', $user_login);
$tg_url = "https://t.me/$bot_username?start={$user_id}_{$login_param}";
$qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($tg_url);

// Переменные для подстановки в твой код
$status_class = $is_tg_connected ? 'status-on' : 'status-off';
if ($is_tg_connected) {
    $status_content = file_get_contents($status_file); // Получаем "Подключен: Имя"
    $status_text = htmlspecialchars($status_content);
} else {
    $status_text = 'Не подключен';
}
$action_text = $is_tg_connected ? 'Отключить' : 'Подключить';
$modal_desc = $is_tg_connected ? '' : 'Отсканируйте QR-код камерой телефона или подключите Telegram на декстопе, нажав на кнопку.';
$modal_link = $is_tg_connected ? 'server.php?action=disconnect' : $tg_url;
$modal_btn_text = $is_tg_connected ? 'Отключить' : 'Открыть';
// --- КОНЕЦ ЛОГИКИ ---
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messenger Connect – Premium Liquid</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1508 1270'><path d='M330 150Q380 50 280 30 180 10 120 70 60 130 40 230 20 330 80 400 120 450 180 470L180 350Q150 340 140 300 130 260 150 220 170 180 210 160 250 140 290 160Z' fill='black'/><path d='M160 120Q200 90 240 110L270 150Q290 190 270 230L240 270Q200 290 170 260 140 230 150 190Z' fill='black'/></svg>">
    <style>
        :root {
            --bg: #ffffff;
            --text: #000000;
            --secondary: #636366;
            --card-bg: #f5f5f7;
            --border: rgba(0, 0, 0, 0.08);
            --blur-bg: rgba(255, 255, 255, 0.85);
            --menu-text: #8e8e93;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            overflow: hidden;
            letter-spacing: -0.02em;
        }

        .app-viewport {
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 80px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            margin-bottom: 48px;
        }

        .section-title {
            font-size: 56px;
            font-weight: 800;
            line-height: 1.1;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            width: 100%;
        }

        .row {
            background: var(--card-bg);
            border-radius: 32px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
            border: 1px solid transparent;
            position: relative;
        }

        .row:hover {
            transform: translateY(-8px);
            background: #ededed;
            border-color: var(--border);
        }

        .chrome-icon {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }

        .row-info {
            width: 100%;
        }

        .row-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .row-status {
            font-size: 14px;
            color: #ff3b30;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .row-action {
            font-size: 16px;
            color: var(--secondary);
            font-weight: 600;
        }

        .chevron-large {
            position: absolute;
            top: 40px;
            right: 40px;
            font-size: 24px;
            color: #c7c7cc;
        }

        .liquid-dock {
            position: fixed;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--blur-bg);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            padding: 10px 16px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.12);
            border: 1px solid var(--border);
            z-index: 1001;
            max-width: 95vw;
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .liquid-dock.visible {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        .dock-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 16px;
            border-right: 1px solid var(--border);
        }

        .nav-item {
            padding: 12px 20px;
            border-radius: 20px;
            text-decoration: none;
            color: var(--menu-text);
            font-size: 15px;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.2s;
        }

        .nav-item:hover {
            background: rgba(0,0,0,0.05);
            color: var(--text);
        }

        .id-label, .time-label {
            font-size: 15px;
            font-weight: 600;
            color: var(--menu-text);
            white-space: nowrap;
        }

        .time-label {
            margin-left: 8px;
            padding-left: 16px;
            border-left: 1px solid var(--border);
            font-variant-numeric: tabular-nums;
            cursor: default;
        }

        .order-button {
            position: fixed;
            right: 40px;
            top: 50%;
            transform: translateX(200px) translateY(-50%);
            background: var(--blur-bg);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            padding: 16px 24px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            border: 1px solid var(--border);
            z-index: 1001;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
            opacity: 0;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
        }

        .order-button.visible {
            transform: translateX(0) translateY(-50%);
            opacity: 1;
        }

        .order-button:hover {
            background: #000000;
            color: #ffffff;
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
            transform: translateX(0) translateY(-50%) scale(1.05);
        }

        .order-button span:first-child {
            filter: grayscale(1);
        }

        .modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.4);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            backdrop-filter: blur(15px);
        }

        .modal-overlay.active { display: flex; }

        .sheet {
            width: 90%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 40px;
            padding: 48px;
            text-align: center;
            box-shadow: 0 40px 80px rgba(0,0,0,0.3);
            border: 1px solid var(--border);
        }

        .qr-placeholder {
            width: 220px; height: 220px;
            background: #f9f9f9;
            border-radius: 32px;
            margin: 32px auto;
            border: 1px solid var(--border);
        }

        .direct-link {
    display: block;
    color: #ffffff;
    background: #000000;
    text-decoration: none;
    font-weight: 700;
    font-size: 18px;
    padding: 20px;
    border-radius: 24px;
    margin-bottom: 12px;
    transition: background-color 0.2s; /* Добавляем плавность для hover */
}

        .cancel-btn {
    width: 100%;
    background: transparent;
    color: var(--secondary);
    border: none;
    padding: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.cancel-btn:hover {
    background: rgba(0,0,0,0.05); /* Легкое затемнение фона */
    border-radius: 12px;
}
    </style>
</head>
<body>

    <div class="app-viewport">
        <header class="section-header">
            <h1 class="section-title">Подключение<br>мессенджеров</h1>
        </header>

        <div class="grid-container">
            <div class="row" onclick="openSheet('Telegram', 'https://t.me/bot')">
                <span class="chevron-large">→</span>
                <svg class="chrome-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0C5.37 0 0 5.37 0 12s5.37 12 12 12 12-5.37 12-12S18.63 0 12 0zm5.56 8.18l-1.91 9.02c-.14.64-.52.8-.1.44l-2.91-2.15-1.4 1.35c-.15.15-.28.28-.58.28l.21-2.95 5.37-4.85c.23-.21-.05-.32-.36-.12l-6.64 4.18-2.86-.89c-.62-.2-.63-.62.13-.91l11.17-4.3c.52-.19.97.12.78.93z" fill="black"/>
                </svg>
                <div class="row-info">
                    <div class="row-title">Telegram</div>
<div class="row-status" style="color: <?php echo $is_tg_connected ? '#34c759' : '#ff3b30'; ?>">
    <?php echo $status_text; ?>
</div>
<div class="row-action"><?php echo $action_text; ?></div>
                </div>
            </div>

            <div class="row" onclick="openSheet('Max', '#')">
                <span class="chevron-large">→</span>
                <svg class="chrome-icon" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M50 100C77.6142 100 100 77.6142 100 50C100 22.3858 77.6142 0 50 0C22.3858 0 0 22.3858 0 50C0 63.3444 5.22307 75.4686 13.7371 84.4444C13.2592 86.4332 12.5 88.5 11.5 90.5C10.5 92.5 11.5 94.5 13.5 94.5C18.5 94.5 25.5 91.5 30.5 87.5C36.4344 95.4294 45.7171 100 56 100H50ZM50 78C65.464 78 78 65.464 78 50C78 34.536 65.464 22 50 22C34.536 22 22 34.536 22 50C22 56.5518 24.2541 62.5768 28.026 67.3611C27.3481 70.0766 25.5 73.5 22.5 76C27.5 76 33.5 74.5 37.5 71.5C41.1396 75.6171 46.331 78 52 78H50Z" fill="black"/>
                </svg>
                <div class="row-info">
                    <div class="row-title">Max</div>
                    <div class="row-status">Не подключен</div>
                    <div class="row-action">Подключить</div>
                </div>
            </div>
        </div>
    </div>

    <nav class="liquid-dock" id="liquidDock">
        <div class="dock-brand">
            <img src="https://agast.ru/wp-content/uploads/2022/05/agast_logo.png" height="18" style="filter: grayscale(1) contrast(5);">
            <span class="id-label">15760</span>
        </div>
        
        <a href="#" class="nav-item">Шахматка</a>
        <a href="#" class="nav-item">Состояние</a>
        <a href="#" class="nav-item">Репутация</a>
        <a href="#" class="nav-item">Рекомендации</a>
        <a href="#" class="nav-item">Отчеты</a>
        <a href="#" class="nav-item">Настройки</a>
        <a href="#" class="nav-item">Поиск</a>
        <a href="#" class="nav-item">У меня вопрос</a>
        <a href="#" class="nav-item">Профиль</a>
        
        <div class="time-label" id="moscowTime">00:00:00</div>
    </nav>

    <a href="#" class="order-button" id="orderButton">
        <span>😊</span>
        <span>Прислать заказ</span>
    </a>

    <div class="modal-overlay" id="sheetOverlay">
        <div class="sheet">
            <h2 id="sheetTitle" style="font-size: 32px; font-weight: 800; margin-bottom: 8px;">Telegram</h2>
<p id="sheetDesc" style="color: var(--secondary); font-size: 16px;"><?php echo $modal_desc; ?></p>

<?php if (!$is_tg_connected): ?>
    <div class="qr-placeholder" style="display: flex; align-items: center; justify-content: center; overflow: hidden;">
        <img src="<?php echo $qr_code_url; ?>" alt="QR Code" style="width: 100%; height: 100%; object-fit: contain;">
    </div>
<?php endif; ?>

<a href="<?php echo $is_tg_connected ? '#' : $modal_link; ?>" 
   id="sheetLink" 
   class="direct-link" 
   <?php echo $is_tg_connected ? '' : 'target="_blank"'; ?> 
   style="<?php echo $is_tg_connected ? 'background: #ff3b30;' : ''; ?>"
   <?php echo $is_tg_connected ? 'onclick="handleDisconnect(event)"' : ''; ?>>
    <?php echo $modal_btn_text; ?>
</a>
            <button class="cancel-btn" onclick="closeSheet()">Отмена</button>
        </div>
    </div>

    <script>
        function openSheet(title, url) {
    // Мы меняем ТОЛЬКО заголовок. 
    // Текст кнопки и её действие уже настроены PHP на сервере.
    document.getElementById('sheetTitle').innerText = title;
    document.getElementById('sheetOverlay').classList.add('active');
}

        function closeSheet() {
            document.getElementById('sheetOverlay').classList.remove('active');
        }

        function updateMoscowTime() {
            const now = new Date();
            const options = { timeZone: 'Europe/Moscow', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            document.getElementById('moscowTime').textContent = new Intl.DateTimeFormat('ru-RU', options).format(now);
        }

        setInterval(updateMoscowTime, 1000);
        updateMoscowTime();

        document.getElementById('sheetOverlay').addEventListener('click', (e) => {
            if(e.target.id === 'sheetOverlay') closeSheet();
        });

        // Dock появляется при приближении мыши к нижней части
        let dockTimeout;
        document.addEventListener('mousemove', (e) => {
            const dock = document.getElementById('liquidDock');
            const windowHeight = window.innerHeight;
            
            if (e.clientY > windowHeight - 150) {
                clearTimeout(dockTimeout);
                dock.classList.add('visible');
            } else {
                clearTimeout(dockTimeout);
                dockTimeout = setTimeout(() => {
                    dock.classList.remove('visible');
                }, 300);
            }
        });

        // Кнопка заказа появляется при приближении мыши к правому краю
        let orderTimeout;
        document.addEventListener('mousemove', (e) => {
            const orderBtn = document.getElementById('orderButton');
            const windowWidth = window.innerWidth;
            
            if (e.clientX > windowWidth - 150) {
                clearTimeout(orderTimeout);
                orderBtn.classList.add('visible');
            } else {
                clearTimeout(orderTimeout);
                orderTimeout = setTimeout(() => {
                    orderBtn.classList.remove('visible');
                }, 300);
            }
        });

        function handleDisconnect(event) {
    event.preventDefault();
    fetch('server.php?action=disconnect')
        .then(() => {
            closeSheet();
            location.reload();
        });
}
    </script>
</body>
</html>