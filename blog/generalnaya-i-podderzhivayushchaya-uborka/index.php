<?php
// Третья статья блога: метаданные и общий шаблон.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../../data/contacts.php';
$pagePath = '/blog/generalnaya-i-podderzhivayushchaya-uborka/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Чем генеральная уборка отличается от поддерживающей и какую выбрать';
$pageTitle = 'Генеральная и поддерживающая уборка — в чём разница';
$pageDescription = 'Чем отличается генеральная уборка от поддерживающей: перечень работ, стоимость, продолжительность и рекомендации мастера по выбору услуги.';
$pageStyle = '/css/article.css?v=1';
$articleTitle = $pageBreadcrumb;
$articleImage = '/img/blog/generalnaya-i-podderzhivayushchaya-uborka.webp';
$articleAlt = 'Поддерживающая уборка квартиры';
$articleDate = '2026-12-01';
$articleBody = __DIR__.'/content.php';
foreach (['head','header','mobile-menu','article-page','footer','widgets','modals','scripts'] as $component) {
    require __DIR__.'/../../components/'.$component.'.php';
}
