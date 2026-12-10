<?php
// Обработчик удаления файла

$uploadDir = __DIR__ . '/uploads/';

// Берём имя файла из GET-параметра
$name = basename($_GET['file'] ?? '');
// ↑ basename() — ВАЖНО!
// Без него можно передать ?file=../../index.php и удалить ЛЮБОЙ файл на сервере

$path = $uploadDir . $name;

// Проверяем, что файл действительно существует и это файл (а не папка)
if ($name !== '' && is_file($path)) {
    unlink($path); // удаляем файл
    header('Location: index.php?msg=' . urlencode('Файл удалён'));
} else {
    header('Location: index.php?error=' . urlencode('Файл не найден'));
}
exit;