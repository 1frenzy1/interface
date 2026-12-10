<?php

// Путь к папке с загруженными файлами
// __DIR__ — это путь к текущему скрипту, чтобы не зависеть от того, откуда его запустили
$uploadDir = __DIR__ . '/uploads/';

// Задание 6: читаем ограничения из php.ini
$maxFile = ini_get('upload_max_filesize'); // макс. размер одного файла
$maxPost = ini_get('post_max_size');       // макс. размер всего POST-запроса

// Сообщения, которые передают нам upload.php и delete.php через GET-параметры
$msg   = $_GET['msg']   ?? '';   // ?? — если ключа нет, подставится пустая строка
$error = $_GET['error'] ?? '';

// Задание 4: получаем список файлов из папки uploads
// scandir() возвращает ВСЁ содержимое папки, включая "." и ".." — их убираем через array_diff
// array_values() — перенумеровывает массив, чтобы индексы шли 0, 1, 2...
$files = array_values(array_diff(scandir($uploadDir), ['.', '..']));

// Задание 4: функция для красивого вывода размера (Б → КБ → МБ → ГБ)
function formatSize(int $bytes): string {
    $units = ['Б', 'КБ', 'МБ', 'ГБ'];
    $i = 0;
    // пока размер >= 1024 и мы не дошли до последней единицы — делим на 1024
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 1) . ' ' . $units[$i];
}

// Считаем общее количество файлов и их суммарный размер
$totalCount = count($files);
$totalSize  = 0;
foreach ($files as $f) {
    if (is_file($uploadDir . $f)) {
        $totalSize += filesize($uploadDir . $f);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Файловый менеджер</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Файловый менеджер</h1>
        <p class="subtitle">Практическая работа: работа с файлами в PHP</p>
    </header>

    <!-- Сообщения об успехе и ошибках -->
    <?php if ($msg): ?>
        <div class="alert success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Форма загрузки -->
    <section class="card">
        <h2>Загрузка файла</h2>
        <div class="limits">
            Ограничения сервера: один файл — до <b><?= $maxFile ?></b>,
            весь запрос — до <b><?= $maxPost ?></b>
        </div>

        <!-- ВАЖНО: enctype="multipart/form-data" — без него файл НЕ отправится! -->
        <form action="upload.php" method="post" enctype="multipart/form-data" class="upload-form">
            <input type="file" name="userfile" required>
            <button type="submit">Загрузить</button>
        </form>

        <p class="hint">Разрешены: jpg, jpeg, png, gif, pdf, txt, docx, xlsx, zip. Не более 5 МБ.</p>
    </section>

    <!-- Список файлов -->
    <section class="card">
        <h2>Загруженные файлы</h2>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>№</th>
                    <th>Имя файла</th>
                    <th>Размер</th>
                    <th>Дата загрузки</th>
                    <th>Действие</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($files)): ?>
                    <tr><td colspan="5" class="empty">Файлов пока нет</td></tr>
                <?php else: ?>
                    <?php foreach ($files as $i => $name): ?>
                        <?php $path = $uploadDir . $name; ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <!-- rawurlencode — чтобы кириллица и пробелы в ссылке работали -->
                                <a href="uploads/<?= rawurlencode($name) ?>" download>
                                    <?= htmlspecialchars($name) ?> <!-- защита от XSS -->
                                </a>
                            </td>
                            <td><?= formatSize(filesize($path)) ?></td>
                            <td><?= date('d.m.Y H:i', filemtime($path)) ?></td>
                            <td>
                                <a class="btn-delete"
                                   href="delete.php?file=<?= urlencode($name) ?>"
                                   onclick="return confirm('Удалить этот файл?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="total">
            Всего файлов: <?= $totalCount ?>, общий размер: <?= formatSize($totalSize) ?>
        </p>
    </section>

    <footer>Выполнил(а): ____________________ · Группа: ________</footer>
</div>
</body>
</html>