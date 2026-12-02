<?php
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/stirka-shtor-i-tyulya/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Стирка штор и тюля';
$pageTitle = 'Стирка штор и тюля в Слуцке — цены | ProCleaning';
$pageDescription = 'Стирка штор и тюля в Слуцке со снятием и обратным навешиванием. Уход за оконным текстилем с учётом материала. Цены от 20 руб. за окно.';
$pageIndexable = false; // Шаблон утверждён; индексация после финального наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
// Цены выводятся PHP; клиентская база тарифов здесь не нужна.
$loadPriceScripts = false;
// Галерея подключается только на страницах с фотографиями работ.
$pageScript = '/js/works.js?v=2';
ob_start();
require __DIR__.'/../components/curtain-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','curtain-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'curtain-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
