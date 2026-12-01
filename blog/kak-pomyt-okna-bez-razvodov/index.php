<?php
// Десятая статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/kak-pomyt-okna-bez-razvodov/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Как помыть окна без разводов в домашних условиях';
$pageTitle = 'Как помыть окна без разводов — пошаговая инструкция';
$pageDescription = 'Как правильно мыть пластиковые и деревянные окна без разводов. Выбор средств, техника работы водосгоном, советы мастера и чек-лист.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/kak-pomyt-okna-bez-razvodov.webp';
$articleAlt = 'Мойка окон';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
