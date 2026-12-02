<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-sanuzla/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка санузла';
$pageTitle = 'Уборка санузла в Слуцке — цены | ProCleaning';
$pageDescription = 'Уборка ванной комнаты и туалета в Слуцке: сантехника, плитка, душевые кабины, известковый налёт. Поддерживающая и генеральная уборка от 40 руб.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/bath-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','bath-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'bath-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
