<?php
// Восемнадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-podgotovit-kvartiru-k-sdache-v-arendu/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как подготовить квартиру к сдаче в аренду или заселению новых жильцов';
$pageTitle = 'Как подготовить квартиру к сдаче в аренду — чек-лист';
$pageDescription = 'Как подготовить квартиру к сдаче в аренду после квартирантов: порядок уборки, проверка мебели и техники, устранение запахов и чек-лист перед заселением.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-podgotovit-kvartiru-k-sdache-v-arendu.webp';
$articleAlt = 'Уборка квартиры перед сдачей в аренду';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
