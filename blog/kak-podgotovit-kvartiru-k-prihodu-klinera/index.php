<?php
// Девятнадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-podgotovit-kvartiru-k-prihodu-klinera/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как подготовить квартиру к приходу клинера: что нужно сделать перед уборкой';
$pageTitle = 'Как подготовить квартиру к приходу клинера — чек-лист';
$pageDescription = 'Что сделать перед приходом клинера: подготовка кухни, ванной, окон и мебели, домашние животные, согласование стоимости и чек-лист перед уборкой.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-podgotovit-kvartiru-k-prihodu-klinera.webp';
$articleAlt = 'Подготовка инвентаря к уборке';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
