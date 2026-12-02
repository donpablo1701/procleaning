<?php
session_start();
$success=$_SESSION['lead_success']??null;
unset($_SESSION['lead_success']);
session_write_close();
header('Cache-Control: no-store');
if (!$success) { header('Location: /',true,303); exit; }
define('PROCLEANING_PAGE',true);
$isHome=false;
require __DIR__.'/../data/contacts.php';
$pagePath='/spasibo/';
$pageTitle='Спасибо за заявку | ProCleaning';
$pageDescription='Подтверждение отправки заявки.';
$pageType='WebPage';
$pageIndexable=false;
$pageStyle='/css/thanks.css?v=1';
$pageScript='/js/thanks.js?v=1';
$back=$success['path'].'#return-scroll-'.(int)$success['scroll'];
foreach(['head','header','mobile-menu'] as $component) require __DIR__.'/../components/'.$component.'.php';
?>
<main class="thanks-page">
  <h1>Спасибо за заявку</h1>
  <p>Ваша заявка отправлена. Я свяжусь с вами по указанному номеру телефона.</p>
  <p>Через <strong id="thanks-count">15</strong> сек. мы вернём вас на предыдущую страницу.</p>
  <a class="btn btn-main" id="thanks-return" href="<?= htmlspecialchars($back,ENT_QUOTES,'UTF-8') ?>">Вернуться к просмотру сайта</a>
</main>
<?php foreach(['footer','widgets','modals','scripts'] as $component) require __DIR__.'/../components/'.$component.'.php'; ?>
