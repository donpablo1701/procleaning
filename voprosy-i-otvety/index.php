<?php
// Тематическая страница вопросов и ответов.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
require __DIR__.'/../data/faq.php';
$pagePath = '/voprosy-i-otvety/';
$pageType = 'FAQPage';
$pageBreadcrumb = 'Вопросы и ответы';
$pageTitle = 'Вопросы и ответы о клининге в Слуцке — ProCleaning';
$pageDescription = 'Ответы на популярные вопросы об уборке квартир, химчистке мебели, стоимости клининга, безопасности, оплате и сотрудничестве с частным мастером в Слуцке.';
$pageStyle = '/css/faq.css?v=1';
foreach (['head','header','mobile-menu','faq-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../components/'.$component.'.php';
}
