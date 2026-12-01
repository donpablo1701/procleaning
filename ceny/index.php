<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/ceny/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Цены';
$pageTitle = 'Цены на клининг в Слуцке — стоимость уборки и химчистки';
$pageDescription = 'Стоимость уборки квартир и домов, химчистки диванов, ковров, мойки окон в Слуцке. Прайс-лист частного мастера ProCleaning.';
$pageStyle = '/css/prices-page.css?v=2';
$pageScript = '/js/prices-page.js?v=1';
ob_start();
require __DIR__.'/../components/prices-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu'] as $component) require __DIR__.'/../components/'.$component.'.php';
echo $pageContent;
foreach (['footer','widgets','modals','scripts'] as $component) require __DIR__.'/../components/'.$component.'.php';
