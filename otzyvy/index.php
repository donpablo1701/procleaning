<?php
// Страница отзывов: общие компоненты и галерея переписок.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__ . '/../data/contacts.php';
// Канонический URL и смысловой тип страницы.
$pagePath = '/otzyvy/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Отзывы клиентов';
require __DIR__ . '/../data/reviews.php';
// До замены демонстрационного содержимого не индексируем страницу.
$pageIndexable = false;
$pageTitle = 'Отзывы клиентов об уборке и химчистке в Слуцке | ProCleaning';
$pageDescription = 'Отзывы о клининговых услугах в Слуцке: уборке квартир и домов, мойке окон и химчистке. Переписки и мнения клиентов частного мастера ProCleaning.';
$pageStyle = '/css/reviews.css?v=2';
$pageScript = '/js/works.js?v=2';
foreach (['head','header','mobile-menu','reviews-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__ . '/../components/' . $component . '.php';
}
