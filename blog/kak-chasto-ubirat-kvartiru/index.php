<?php
// Вторая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-chasto-ubirat-kvartiru/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как часто нужно убирать квартиру: график ежедневной, еженедельной и генеральной уборки';
$pageTitle = 'Как часто нужно убирать квартиру — график уборки';
$pageDescription = 'Как часто нужно мыть полы, протирать пыль и делать генеральную уборку квартиры. Готовые графики уборки на неделю и месяц, советы мастера.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-chasto-ubirat-kvartiru.webp';
$articleAlt = 'Уборка жилой комнаты';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
