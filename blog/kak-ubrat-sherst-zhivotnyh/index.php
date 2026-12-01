<?php
// Пятнадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-ubrat-sherst-zhivotnyh/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как убрать шерсть животных с диванов, ковров и других поверхностей';
$pageTitle = 'Как убрать шерсть животных с дивана, ковра и одежды';
$pageDescription = 'Как удалить кошачью и собачью шерсть с мебели, ковров, одежды и пола. Эффективные способы уборки, выбор инвентаря и рекомендации мастера.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-ubrat-sherst-zhivotnyh.webp';
$articleAlt = 'Удаление шерсти животных с дивана';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
