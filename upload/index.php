<?php
declare(strict_types=1);

/**
 * Получает список изображений в указанной директории.
 *
 * @param string $dir Путь к директории.
 * @return array<int, string> Массив имён файлов изображений.
 */
function getImages(string $dir): array
{
    $images = [];
    if (!is_dir($dir)) {
        return $images;
    }

    $files = scandir($dir);
    if ($files === false) {
        return $images;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        $path = $dir . '/' . $file;
        if (!is_file($path)) {
            continue;
        }
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, $allowedExtensions, true)) {
            $images[] = $file;
        }
    }
    return $images;
}

$dir = __DIR__;
$images = getImages($dir);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея изображений</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f0f0f0;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }
        .gallery a {
            display: block;
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .gallery a:hover {
            transform: scale(1.03);
        }
        .gallery img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
        }
    </style>
</head>
<body>
    <h1>Галерея</h1>
    <?php if (empty($images)): ?>
        <p>Изображений пока нет.</p>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $image): ?>
                <a href="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" target="_blank">
                    <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>">
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
