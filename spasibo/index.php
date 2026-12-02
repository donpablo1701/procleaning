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
$pageStyle='/css/thanks.css?v=2';
$pageScript='/js/thanks.js?v=1';
$back=$success['path'].'#return-scroll-'.(int)$success['scroll'];
foreach(['head','header','mobile-menu'] as $component) require __DIR__.'/../components/'.$component.'.php';
?>
<main class="thanks-page">
  <section class="thanks-card" aria-labelledby="thanks-title">
    <div class="thanks-icon" aria-hidden="true">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
    </div>
    <h1 id="thanks-title">Спасибо за заявку!</h1>
    <p class="thanks-message">Ваша заявка успешно отправлена. Я свяжусь с вами по указанному номеру телефона, чтобы обсудить детали заказа.</p>
    <a class="btn btn-main" id="thanks-return" href="<?= htmlspecialchars($back,ENT_QUOTES,'UTF-8') ?>">Вернуться к просмотру сайта</a>
    <p class="thanks-timer">Автоматический возврат на предыдущую страницу через <strong id="thanks-count">15</strong> сек.</p>
  </section>
</main>
<?php foreach(['footer','widgets','modals','scripts'] as $component) require __DIR__.'/../components/'.$component.'.php'; ?>
