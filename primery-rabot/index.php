<?php
// Страница портфолио: общие компоненты и отдельная галерея.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__ . '/../data/contacts.php';
$pageTitle = 'Примеры работ до и после — уборка и химчистка в Слуцке | ProCleaning';
$pageDescription = 'Фотографии до и после уборки квартир, домов и химчистки мебели в Слуцке. Примеры работ частного мастера ProCleaning.';
$pageStyle = '/css/works.css?v=2';
$pageScript = '/js/works.js?v=2';
foreach (['head','header','mobile-menu','works-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__ . '/../components/' . $component . '.php';
}
