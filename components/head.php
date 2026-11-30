<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!doctype html>
<html lang="ru">
<!-- НАЧАЛО: настройки страницы — SEO, шрифты, предварительная загрузка фото и подключение CSS. -->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php if (!empty($isHome)): ?>
<link rel="preload" as="image" href="/img/hero-bg-mobile.webp" media="(max-width: 959px)">
<link rel="preload" as="image" href="/img/hero-bg-1440.webp" media="(min-width: 960px) and (max-width: 1440px)">
<link rel="preload" as="image" href="/img/hero-bg-1920.webp" media="(min-width: 1441px)">

<?php endif; ?>
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marck+Script&family=Nunito:wght@400;600;700;800;900&display=swap">
<link rel="stylesheet" href="/css/style.css">
<?php if (!empty($pageStyle)): ?>
<link rel="stylesheet" href="<?= htmlspecialchars($pageStyle, ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>

<!-- КОНЕЦ: настройки страницы. -->
<!-- Проверка автоматического обновления ProCleaning: 2026-11-30 -->
</head>
<body>
