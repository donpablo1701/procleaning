<?php
// Шестнадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-ubrat-zapah-zhivotnyh/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как избавиться от неприятного запаха в квартире после домашних животных';
$pageTitle = 'Как убрать запах кошки и собаки в квартире — советы мастера';
$pageDescription = 'Как избавиться от запаха домашних животных и кошачьей мочи в квартире. Способы очистки диванов, ковров, полов и устранения источников запаха.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-ubrat-zapah-zhivotnyh.webp';
$articleAlt = 'Очистка дивана от загрязнений после животных';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
