<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/himchistka-kovrolina/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Химчистка ковролина';
$pageTitle = 'Химчистка ковролина в Слуцке — цены | ProCleaning';
$pageDescription = 'Химчистка ковролина в Слуцке: чистка стационарных ковровых покрытий в домах и офисах на месте. Стоимость от 6,40 руб./м².';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/carpet-floor-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','carpet-floor-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'carpet-floor-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
