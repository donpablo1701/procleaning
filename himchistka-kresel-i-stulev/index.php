<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/himchistka-kresel-i-stulev/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Химчистка кресел и стульев';
$pageTitle = 'Химчистка кресел и стульев в Слуцке — цены | ProCleaning';
$pageDescription = 'Химчистка кресел и стульев в Слуцке: мягкие сиденья, спинки и подлокотники. Чистка домашней и офисной мебели от 12 руб. за предмет.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/chair-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','chair-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'chair-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
