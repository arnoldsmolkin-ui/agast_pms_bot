<?php
// Токен твоего бота
$botToken = "7683396622:AAEXDIJfnFDQSuxmmwi6YhjqL6IOEPSElyI";
$apiUrl = "https://api.telegram.org/bot$botToken/";

echo "Бот запущен (Safe Mode)... (Нажми Ctrl+C для выхода)\n";

$lastUpdateId = 0;

while (true) {
    $url = $apiUrl . "getUpdates?offset=" . ($lastUpdateId + 1) . "&timeout=30";
    
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: PHP\r\n",
            "ignore_errors" => true,
            "timeout" => 35
        ],
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false,
        ]
    ];

    $context = stream_context_create($opts);
    $response = @file_get_contents($url, false, $context);

    if ($response === false) {
        echo "Ошибка соединения. Пробую еще раз...\n";
        sleep(2);
        continue;
    }

    $updates = json_decode($response, true);

    if (isset($updates['result']) && is_array($updates['result'])) {
        foreach ($updates['result'] as $update) {
            $lastUpdateId = $update['update_id'];

            if (isset($update['message'])) {
                $chatId = $update['message']['chat']['id'];
                $text = $update['message']['text'] ?? '';
                $firstName = $update['message']['from']['first_name'] ?? 'Пользователь';

                echo "Получено сообщение от $firstName: $text\n";

                if (strpos($text, '/start') === 0 || empty($text)) {
                    // 1. Записываем только "Подключен"
                    file_put_contents('tg_status.txt', 'Подключен');

                    $replyText = "Здравствуйте, $firstName! 👋\nВаши уведомления успешно настроены.";
                    
                    // 2. Упрощенная отправка без сложных вложений для теста
                    $sendUrl = $apiUrl . "sendMessage?chat_id=$chatId&text=" . urlencode($replyText);
                    @file_get_contents($sendUrl, false, $context);
                    
                    echo "Ответ отправлен!\n";
                }
            }
        }
    }
    usleep(500000); 
}