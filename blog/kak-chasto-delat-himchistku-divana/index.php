<?php
// Тринадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-chasto-delat-himchistku-divana/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как часто нужно делать химчистку дивана и почему обычного пылесоса недостаточно';
$pageTitle = 'Как часто нужно делать химчистку дивана — советы мастера';
$pageDescription = 'Как часто проводить химчистку дивана, какие загрязнения не удаляет пылесос и по каким признакам определить необходимость глубокой чистки мебели.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-chasto-delat-himchistku-divana.webp';
$articleAlt = 'Экстракторная химчистка дивана';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
