<?php
// Семнадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-uhazhivat-za-shtorami/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как правильно ухаживать за шторами: стирка, чистка и распространённые ошибки';
$pageTitle = 'Как стирать и чистить шторы и тюль — советы мастера';
$pageDescription = 'Как правильно стирать шторы и тюль, выбирать температуру и режим стирки. Уход за льняными, рулонными шторами и блэкаутом. Советы по чистке и сушке.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-uhazhivat-za-shtorami.webp';
$articleAlt = 'Удаление пыли со штор';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
