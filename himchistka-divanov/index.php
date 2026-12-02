<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/himchistka-divanov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Химчистка диванов';
$pageTitle = 'Химчистка диванов в Слуцке — цены | ProCleaning';
$pageDescription = 'Химчистка диванов в Слуцке: прямые, угловые и кожаные диваны. Очистка обивки с учётом материала, цены от 40 руб., оплата после приёмки.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/sofa-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','sofa-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'sofa-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
