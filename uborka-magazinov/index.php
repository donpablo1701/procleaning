<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-magazinov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка магазинов';
$pageTitle = 'Уборка магазинов в Слуцке — цены | ProCleaning';
$pageDescription = 'Разовая и регулярная уборка магазинов в Слуцке: торговые залы, входные зоны, кассы и подсобные помещения. Клининг торговых помещений, цены за м².';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/shop-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','shop-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'shop-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
