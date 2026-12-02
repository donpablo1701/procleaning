<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/generalnaya-uborka/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Генеральная уборка';
$pageTitle = 'Генеральная уборка квартир и домов в Слуцке — цены | ProCleaning';
$pageDescription = 'Генеральная уборка квартир и домов в Слуцке. Частный мастер по клинингу, собственное оборудование, бесплатная оценка и оплата после приёмки.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/general-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','general-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'general-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
