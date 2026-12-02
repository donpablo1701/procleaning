<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/himchistka-matrasov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Химчистка матрасов';
$pageTitle = 'Химчистка матрасов в Слуцке — цены | ProCleaning';
$pageDescription = 'Химчистка матрасов в Слуцке: односпальные и двуспальные матрасы, очистка спальной поверхности от бытовых загрязнений. Цены от 40 руб.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/mattress-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','mattress-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'mattress-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
