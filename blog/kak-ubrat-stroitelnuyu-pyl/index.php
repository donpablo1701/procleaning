<?php
// Пятая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-ubrat-stroitelnuyu-pyl/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как избавиться от строительной пыли в квартире после ремонта';
$pageTitle = 'Как избавиться от строительной пыли после ремонта';
$pageDescription = 'Как убрать строительную пыль после ремонта, очистить полы, стены, мебель и воздух. Причины повторного появления пыли, советы мастера и чек-лист.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-ubrat-stroitelnuyu-pyl.webp';
$articleAlt = 'Удаление строительной пыли';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
