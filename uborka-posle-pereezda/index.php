<?php
// Настройки страницы услуги: метаданные, контекст заявок и ресурсы.
define('PROCLEANING_PAGE', true);
$isHome = false;
require __DIR__.'/../data/contacts.php';
$pagePath = '/uborka-posle-pereezda/';
$pageType = 'WebPage';
$pageBreadcrumb = 'Уборка после переезда';
$pageTitle = 'Уборка после переезда в Слуцке — цены | ProCleaning';
$pageDescription = 'Уборка квартир и домов после переезда и перед заселением в Слуцке. Клининг до доставки мебели или передачи ключей. Бесплатная оценка, оплата после приёмки.';
$pageIndexable = false; // Временный noindex до окончательного наполнения и аудита.
$pageStyle = '/css/service.css?v=7';
$loadPriceScripts = false; // Стоимость читается из data/prices.js на стороне PHP.
$pageScript = '/js/works.js?v=2'; // Только галерея реальных работ.
ob_start();
require __DIR__.'/../components/move-cleaning-page.php';
$pageContent = ob_get_clean();
foreach (['head','header','mobile-menu','move-cleaning-page','footer','widgets','modals','scripts'] as $component) {
    if ($component === 'move-cleaning-page') { echo $pageContent; continue; }
    require __DIR__.'/../components/'.$component.'.php';
}
