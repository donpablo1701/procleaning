<?php
// Страница контактов частного мастера.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/kontakty/';
$pageType = 'ContactPage';
$pageBreadcrumb = 'Контакты';
$pageTitle = 'Контакты частного мастера по клинингу в Слуцке — ProCleaning';
$pageDescription = 'Контакты частного мастера по уборке и химчистке в Слуцке. Телефон, мессенджеры, консультация и заказ услуг.';
$pageStyle = '/css/contacts-page.css?v=2';
foreach (['head','header','mobile-menu','contacts-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../components/'.$component.'.php';
}
