<?php
// Страница доверия к мастеру: общие компоненты сайта и отдельный контент.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__ . '/../data/contacts.php';
// Канонический URL и смысловой тип страницы.
$pagePath = '/o-mastere/';
$pageType = 'AboutPage';
$pageBreadcrumb = 'О мастере';
$pageTitle = 'Частный мастер по уборке в Слуцке — Вячеслав | ProCleaning';
$pageDescription = 'Вячеслав — частный мастер по клинингу, уборке квартир и домов в Слуцке. Работаю с 2024 года, бесплатная оценка, согласованная цена и оплата после проверки.';
$pageStyle = '/css/about.css?v=10';
// Рендерим содержимое один раз для HTML и FAQ-разметки.
ob_start();
require __DIR__ . '/../components/about-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','about-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'about-page') { echo $pageContent; continue; }
    require __DIR__ . '/../components/' . $component . '.php';
}
