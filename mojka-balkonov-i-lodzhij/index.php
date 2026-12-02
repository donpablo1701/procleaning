<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/mojka-balkonov-i-lodzhij/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Мойка балконов и лоджий';
$pageTitle = 'Мойка балконов и лоджий в Слуцке — цены | ProCleaning';
$pageDescription = 'Мойка балконов и лоджий в Слуцке: стёкла, рамы и доступные направляющие. Стоимость от 8 руб./м² остекления. Частный мастер, оплата после приёмки.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/balcony-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','balcony-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'balcony-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
