<?php
// Дополнительное направление: метаданные и простой общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-territorii/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка территории';
$pageTitle = 'Уборка территории и участков в Слуцке — ProCleaning';
$pageDescription = 'Уборка участков, листвы, снега и мусора, обрезка веток, распил лежащей древесины и уход за местами захоронений в Слуцке. Выезд за город по договорённости.';
$pageStyle = '/css/article.css?v=1';
$outdoorTitle = 'Уборка территории и участков в Слуцке';
$outdoorImage = is_file(__DIR__.'/../img/uborka-territorii.webp') ? '/img/uborka-territorii.webp' : '/img/uborka-territorii-placeholder.svg';
$outdoorAlt = 'Ухоженная территория частного дома с чистыми дорожками';
$outdoorBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','outdoor-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../components/'.$component.'.php';
}
