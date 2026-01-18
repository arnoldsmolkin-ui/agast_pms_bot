<?php
// server.php

// 1. Если бот присылает данные о подключении
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $statusFile = 'status.txt';

    if ($action === 'connect') {
        file_put_contents($statusFile, 'connected');
        echo "Статус изменен на: Подключен";
    } elseif ($action === 'disconnect') {
        file_put_contents($statusFile, 'disconnected');
        echo "Статус изменен на: Отключен";
    }
    exit;
}

// 2. Функция для проверки статуса (вызовем её в HTML)
function getStatus() {
    $statusFile = 'status.txt';
    if (file_exists($statusFile)) {
        return trim(file_get_contents($statusFile));
    }
    return 'disconnected';
}
?>