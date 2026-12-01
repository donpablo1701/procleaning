<?php
// Шестая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-otmyt-kuhnyu-ot-zhira/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как отмыть кухню от застарелого жира: шкафы, фасады, плитка и вытяжка';
$pageTitle = 'Как отмыть кухню от застарелого жира — советы мастера';
$pageDescription = 'Чем отмыть застарелый жир с кухонных шкафов, фасадов, плитки и вытяжки. Безопасные способы очистки, рекомендации мастера и чек-лист уборки.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-otmyt-kuhnyu-ot-zhira.webp';
$articleAlt = 'Очистка кухонных поверхностей от жира';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
