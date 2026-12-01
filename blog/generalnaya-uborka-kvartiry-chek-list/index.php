<?php
// Первая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/generalnaya-uborka-kvartiry-chek-list/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как правильно сделать генеральную уборку квартиры: пошаговый план и чек-лист';
$pageTitle = 'Генеральная уборка квартиры: пошаговый план и чек-лист';
$pageDescription = 'Как правильно сделать генеральную уборку квартиры своими руками. Порядок уборки комнат, кухни и санузла, полезные советы и подробный чек-лист от мастера.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/generalnaya-uborka-kvartiry-chek-list.webp';
$articleAlt = 'Инвентарь для генеральной уборки квартиры';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
