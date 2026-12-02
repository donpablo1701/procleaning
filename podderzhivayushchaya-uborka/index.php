<?php
// Настройки страницы услуги: метаданные, контекст заявок и ресурсы.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/podderzhivayushchaya-uborka/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Поддерживающая уборка';
$pageTitle = 'Поддерживающая уборка квартир и домов в Слуцке — цены | ProCleaning';
$pageDescription = 'Поддерживающая уборка квартир и домов в Слуцке: пыль, полы, кухня и санузел. Частный мастер по клинингу Вячеслав, оценка бесплатно в городе, оплата после приёмки.';
$pageIndexable = false; // Временный noindex до окончательного наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
$loadPriceScripts = false; // Стоимость читается из data/prices.js на стороне PHP.
$pageScript = '/js/works.js?v=2'; // Только галерея реальных работ.
ob_start();
require __DIR__.'/../components/regular-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','regular-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'regular-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
