<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/himchistka-myagkoj-mebeli/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Химчистка мягкой мебели';
$pageTitle = 'Химчистка мягкой мебели в Слуцке — цены | ProCleaning';
$pageDescription = 'Химчистка мягкой мебели в Слуцке: диваны, кресла, стулья и матрасы. Уход с учётом материала обивки, цены от 12 руб., оплата после приёмки.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/furniture-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','furniture-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'furniture-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
