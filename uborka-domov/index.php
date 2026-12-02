<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-domov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка домов и коттеджей';
$pageTitle = 'Уборка домов и коттеджей в Слуцке — цены | ProCleaning';
$pageDescription = 'Клининг частных домов и коттеджей в Слуцке: уборка жилых помещений, лестниц и санузлов. Тарифы за м², бесплатная оценка, оплата после приёмки.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/house-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','house-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'house-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
