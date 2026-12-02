<?php
// Настройки страницы услуги: метаданные, контекст заявок и ресурсы.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-posle-kvartirantov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка после квартирантов';
$pageTitle = 'Уборка после квартирантов в Слуцке — цены | ProCleaning';
$pageDescription = 'Уборка квартир после квартирантов в Слуцке: очистка кухни, санузла, мебели и доступных поверхностей. Клининг перед повторной сдачей жилья от 144 руб.';
$pageIndexable = false; // Временный noindex до окончательного наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
$loadPriceScripts = false; // Стоимость читается из data/prices.js на стороне PHP.
$pageScript = '/js/works.js?v=2'; // Только галерея реальных работ.
ob_start();
require __DIR__.'/../components/tenant-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','tenant-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'tenant-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
