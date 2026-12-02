<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-kuhni/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка кухни';
$pageTitle = 'Уборка кухни в Слуцке — цены | ProCleaning';
$pageDescription = 'Уборка кухни в Слуцке: очистка фасадов, фартука, плиты и мойки от жира. Поддерживающий, генеральный и полный клининг кухни. Стоимость от 40 руб.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/kitchen-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','kitchen-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'kitchen-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
