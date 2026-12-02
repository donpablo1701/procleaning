<?php
// Главная страница: общие компоненты подключаются на сервере.
define('PROCLEANING_PAGE', true);
// На главной якоря локальные; на внутренних страницах ведут на главную.
$isHome = true;
// Уникальные стили главной страницы.
$pageStyle = '/css/home.css?v=5';
require __DIR__ . '/data/contacts.php';
// Индивидуальные SEO-данные главной страницы.
// Канонический URL и смысловой тип страницы.
$pagePath = '/';
$pageType = 'WebPage';
$pageTitle = 'Уборка квартир и домов в Слуцке — услуги клининга | ProCleaning';
$pageDescription = 'Уборка квартир и домов в Слуцке: генеральная, после ремонта, мойка окон, химчистка мебели. Услуги клининга от частного мастера, цена до начала работы, оплата после приёмки.';
// Рендерим содержимое один раз для HTML и FAQ-разметки.
ob_start();
require __DIR__ . '/components/home.php';
$pageContent = ob_get_clean();
// Порядок компонентов соответствует исходной HTML-странице.
require __DIR__ . '/components/head.php';
require __DIR__ . '/components/header.php';
require __DIR__ . '/components/mobile-menu.php';
echo $pageContent;
require __DIR__ . '/components/footer.php';
require __DIR__ . '/components/widgets.php';
require __DIR__ . '/components/modals.php';
require __DIR__ . '/components/scripts.php';
