<?php
// Обработчик загрузки файла

$uploadDir = __DIR__ . '/uploads/';

// Разрешённые расширения (Задание 3)
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'docx', 'xlsx', 'zip'];

// Максимальный размер файла в байтах (5 МБ)
$maxSize = 5 * 1024 * 1024;

// Вспомогательная функция: вернуться на главную с ошибкой
function back(string $param, string $text): void {
    header('Location: index.php?' . $param . '=' . urlencode($text));
    exit; // обязательно! иначе скрипт продолжит выполняться
}

// ===== Задание 3: проверка превышения post_max_size =====
// Если POST-запрос больше post_max_size, то $_FILES и $_POST будут пустыми,
// но $_SERVER['CONTENT_LENGTH'] покажет, что что-то пришло
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && empty($_FILES)
    && ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    back('error', 'Размер запроса превышает post_max_size (' . ini_get('post_max_size') . ')');
}

// Проверяем, что файл вообще пришёл
$file = $_FILES['userfile'] ?? null;
if ($file === null) {
    back('error', 'Файл не был отправлен');
}

// ===== Задание 3: проверка кода ошибки =====
if ($file['error'] === UPLOAD_ERR_NO_FILE) {
    back('error', 'Файл не выбран');
}
if ($file['error'] === UPLOAD_ERR_INI_SIZE) {
    back('error', 'Размер файла превышает upload_max_filesize (' . ini_get('upload_max_filesize') . ')');
}
if ($file['error'] === UPLOAD_ERR_FORM_SIZE) {
    back('error', 'Размер файла превышает ограничение формы');
}
if ($file['error'] !== UPLOAD_ERR_OK) {
    back('error', 'Ошибка загрузки, код: ' . $file['error']);
}

// ===== Задание 3: проверка размера (в скрипте) =====
if ($file['size'] > $maxSize) {
    back('error', 'Файл больше 5 МБ');
}

// ===== Задание 3: проверка расширения =====
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed, true)) {
    back('error', 'Недопустимый тип файла: .' . $ext);
}

// ===== Задание 2: безопасное имя файла =====
// basename() — убирает путь (защита от ../)
// preg_replace — оставляет только буквы, цифры, точку, дефис и подчёркивание
$name = basename($file['name']);
$name = preg_replace('/[^\w.\-]/u', '_', $name);

// Если файл с таким именем уже есть — добавляем метку времени
if (file_exists($uploadDir . $name)) {
    $name = time() . '_' . $name;
}

// ===== Задание 2: перемещаем файл из временной папки в uploads =====
// move_uploaded_file() проверяет, что файл реально пришёл через форму (безопаснее, чем copy())
if (move_uploaded_file($file['tmp_name'], $uploadDir . $name)) {
    back('msg', 'Файл ' . $name . ' успешно загружен');
} else {
    back('error', 'Не удалось сохранить файл');
}