<?php
// Седьмая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-ochistit-duhovku/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как очистить духовку от жира и нагара в домашних условиях';
$pageTitle = 'Как очистить духовку от жира и нагара — советы мастера';
$pageDescription = 'Как отмыть духовку от застарелого жира и нагара, очистить стекло, противни и решётки. Безопасные способы очистки и пошаговый чек-лист.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-ochistit-duhovku.webp';
$articleAlt = 'Очистка духовки от нагара';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
