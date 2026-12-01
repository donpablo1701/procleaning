<?php
// Главная блога: статьи располагаются в /blog/название-статьи/.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
require __DIR__.'/../data/blog.php';
$pagePath = '/blog/';
$pageType = 'CollectionPage';
$pageBreadcrumb = 'Блог';
$pageTitle = 'Блог о клининге — советы по уборке и химчистке | ProCleaning';
$pageDescription = 'Полезные статьи об уборке квартир и домов, уходе за мебелью и коврами от частного мастера ProCleaning в Слуцке.';
$pageStyle = '/css/blog.css?v=1';
// До появления опубликованных статей не индексируем демонстрационный каталог.
$pageIndexable = count($blogArticles) > 0;
foreach (['head','header','mobile-menu','blog-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../components/'.$component.'.php';
}
