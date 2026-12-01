<?php
// Четвёртая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-ubrat-kvartiru-posle-remonta/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как убрать квартиру после ремонта: последовательность работ и распространённые ошибки';
$pageTitle = 'Как убрать квартиру после ремонта — пошаговая инструкция';
$pageDescription = 'Как правильно убрать квартиру после ремонта, удалить строительную пыль, следы краски и клея. Последовательность работ, советы мастера и чек-лист.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-ubrat-kvartiru-posle-remonta.webp';
$articleAlt = 'Уборка помещения после ремонта';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
