<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-kvartir/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка квартир';
$pageTitle = 'Уборка квартир в Слуцке — цены на клининг | ProCleaning';
$pageDescription = 'Уборка квартир в Слуцке: поддерживающая, генеральная, после ремонта и переезда. Цены по площади и комнатам, бесплатная оценка, оплата после приёмки.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/apartment-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','apartment-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'apartment-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
