<?php
// Девятая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-otmyt-shvy-mezhdu-plitkoy/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как отмыть швы между плиткой в ванной и на кухне';
$pageTitle = 'Как отмыть швы между плиткой — советы мастера';
$pageDescription = 'Как очистить межплиточные швы от жира, грязи, плесени и известкового налёта. Безопасные способы очистки затирки и пошаговый чек-лист.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-otmyt-shvy-mezhdu-plitkoy.webp';
$articleAlt = 'Очистка межплиточных швов';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
