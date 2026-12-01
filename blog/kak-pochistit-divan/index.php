<?php
// Двенадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-pochistit-divan/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как почистить диван в домашних условиях от грязи, пятен и запаха';
$pageTitle = 'Как почистить диван в домашних условиях от пятен и запаха';
$pageDescription = 'Как самостоятельно почистить диван от грязи, жира, пятен и неприятного запаха. Выбор средств для разных тканей и рекомендации мастера.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-pochistit-divan.webp';
$articleAlt = 'Чистка обивки дивана щёткой';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
