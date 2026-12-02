<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/himchistka-kovrov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Химчистка ковров';
$pageTitle = 'Химчистка ковров в Слуцке — цены | ProCleaning';
$pageDescription = 'Химчистка ковров в Слуцке: чистка короткого и длинного ворса с учётом материала и загрязнений. Стоимость от 5,60 руб./м².';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/carpet-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','carpet-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'carpet-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
