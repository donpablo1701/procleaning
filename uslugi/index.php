<?php
// Каталог услуг, не шаблон отдельной услуги.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uslugi/';
$pageType = 'CollectionPage';
$pageBreadcrumb = 'Услуги';
$pageTitle = 'Клининговые услуги в Слуцке — уборка и химчистка | ProCleaning';
$pageDescription = 'Все услуги частного мастера в Слуцке: уборка квартир и домов, мойка окон, химчистка диванов и ковров. Бесплатная оценка стоимости.';
$pageStyle = '/css/catalog.css?v=1';
foreach (['head','header','mobile-menu','catalog-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../components/'.$component.'.php';
}
