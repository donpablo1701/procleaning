<?php
// Одиннадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-otmyt-okna-posle-remonta/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как отмыть пластиковые окна после ремонта: краска, скотч, плёнка и строительная пыль';
$pageTitle = 'Как отмыть пластиковые окна после ремонта — советы мастера';
$pageDescription = 'Как очистить пластиковые окна после ремонта от краски, грунтовки, скотча, защитной плёнки и монтажной пены. Безопасные способы и чек-лист.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/hero-bg-1440.webp';
$articleAlt = 'Инвентарь для уборки квартиры';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
