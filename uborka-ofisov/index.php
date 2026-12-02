<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-ofisov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка офисов';
$pageTitle = 'Уборка офисов в Слуцке — цены | ProCleaning';
$pageDescription = 'Разовая и регулярная уборка офисов в Слуцке. Рабочие места, переговорные, общие зоны и санузлы. Офисный клининг по согласованному графику, цены за м².';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/office-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','office-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'office-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
