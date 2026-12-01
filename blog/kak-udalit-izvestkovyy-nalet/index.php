<?php
// Восьмая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-udalit-izvestkovyy-nalet/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как удалить известковый налёт в ванной комнате: плитка, сантехника и душевая кабина';
$pageTitle = 'Как удалить известковый налёт в ванной — советы мастера';
$pageDescription = 'Чем удалить застарелый известковый налёт со смесителей, плитки, ванны и душевой кабины. Безопасные способы очистки сантехники и чек-лист уборки.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-udalit-izvestkovyy-nalet.webp';
$articleAlt = 'Удаление известкового налёта в ванной';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
