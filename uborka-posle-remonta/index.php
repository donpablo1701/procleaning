<?php
// Настройки страницы услуги: метаданные, контекст заявок и ресурсы.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-posle-remonta/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка после ремонта';
$pageTitle = 'Уборка квартир и домов после ремонта в Слуцке — цены | ProCleaning';
$pageDescription = 'Уборка после ремонта в Слуцке: удаление строительной пыли, очистка следов отделки и мытьё полов. Послеремонтный клининг от частного мастера Вячеслава, бесплатная оценка в городе.';
$pageIndexable = false; // Временный noindex до окончательного наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
$loadPriceScripts = false; // Стоимость читается из data/prices.js на стороне PHP.
$pageScript = '/js/works.js?v=2'; // Только галерея реальных работ.
ob_start();
require __DIR__.'/../components/repair-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','repair-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'repair-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
