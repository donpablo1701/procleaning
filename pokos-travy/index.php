<?php
// Дополнительное направление: метаданные и простой общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/pokos-travy/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Покос травы';
$pageTitle = 'Покос травы и бурьяна в Слуцке — ProCleaning';
$pageDescription = 'Покос травы на дачах, частных и придомовых участках в Слуцке профессиональным инструментом STIHL. Выезд в район и Солигорск по договорённости.';
$pageStyle = '/css/article.css?v=1';
$outdoorTitle = 'Покос травы и бурьяна в Слуцке';
$outdoorImage = is_file(__DIR__.'/../img/pokos-travy.webp') ? '/img/pokos-travy.webp' : '/img/pokos-travy-placeholder.svg';
$outdoorAlt = 'Свежескошенная трава на участке частного дома';
$outdoorBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','outdoor-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../components/'.$component.'.php';
}
