<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/mojka-vitrin/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Мойка витрин';
$pageTitle = 'Мойка витрин в Слуцке — цены | ProCleaning';
$pageDescription = 'Мойка витрин магазинов и коммерческих помещений в Слуцке: стёкла, рамы и входные двери. Разовая и регулярная мойка от 8 руб./м².';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/showcase-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','showcase-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'showcase-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
