<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/kalkulyator/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Калькулятор';
$pageTitle = 'Калькулятор стоимости уборки в Слуцке — рассчитать цену клининга';
$pageDescription = 'Рассчитайте предварительную стоимость уборки квартиры, дома, химчистки мебели, ковров и мойки окон в Слуцке. Онлайн-калькулятор ProCleaning.';
$pageStyle = '/css/calculator.css?v=5';
$pageScript = '/js/calculator.js?v=5';
ob_start();
require __DIR__.'/../components/calculator-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu'] as $component) require __DIR__.'/../components/'.$component.'.php';
echo $pageContent;
foreach (['footer','widgets','modals','scripts'] as $component) require __DIR__.'/../components/'.$component.'.php';
