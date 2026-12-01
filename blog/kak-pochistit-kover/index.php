<?php
// Четырнадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-pochistit-kover/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как почистить ковёр в домашних условиях, не повредив ворс';
$pageTitle = 'Как почистить ковёр в домашних условиях — советы мастера';
$pageDescription = 'Как почистить ковёр прямо на полу, удалить пятна, шерсть и неприятный запах. Выбор средств для разных материалов и рекомендации по безопасной чистке.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-pochistit-kover.webp';
$articleAlt = 'Чистка ковра пылесосом';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
