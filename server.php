<?php
// server.php
if (isset($_GET['action']) && $_GET['action'] === 'disconnect') {
    $statusFile = 'tg_status.txt';
    if (file_exists($statusFile)) {
        unlink($statusFile); // Удаляем файл
    }
    echo "success"; // Отвечаем JavaScript-у, что всё ок
    exit;
}
?>