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
$pageDescription = 'Вячеслав — частный мастер по уборке квартир и домов в Слуцке. Более двух лет опыта, бесплатная оценка, согласованная цена и оплата после проверки.';
$pageStyle = '/css/about.css?v=9';
foreach (['head','header','mobile-menu','about-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__ . '/../components/' . $component . '.php';
}
