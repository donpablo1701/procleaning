<?php
// Двадцатая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/skolko-stoit-uborka-kvartiry-v-slutske/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Сколько стоит уборка квартиры в Слуцке и от чего зависит цена клининга';
$pageTitle = 'Сколько стоит уборка квартиры в Слуцке — цены и расчёт';
$pageDescription = 'От чего зависит стоимость уборки квартиры в Слуцке: виды клининга, дополнительные работы, примеры расчёта и способы избежать лишних расходов.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/skolko-stoit-uborka-kvartiry-v-slutske.webp';
$articleAlt = 'Оценка объёма уборки квартиры';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
