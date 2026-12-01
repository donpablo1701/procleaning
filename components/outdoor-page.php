<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?>
<main id="top" class="works-page article-page"><div class="wrap">
<nav class="works-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / <?= htmlspecialchars($pageBreadcrumb, ENT_QUOTES, 'UTF-8') ?></nav>
<img class="article-cover" src="<?= htmlspecialchars($outdoorImage, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($outdoorAlt, ENT_QUOTES, 'UTF-8') ?>" width="1500" height="650">
<h1><?= htmlspecialchars($outdoorTitle, ENT_QUOTES, 'UTF-8') ?></h1>
<div class="article-body"><?php require $outdoorBody; ?></div>
<div class="article-bottom"><button class="btn-order" type="button" data-open="call-modal" data-service="<?= htmlspecialchars($pageBreadcrumb, ENT_QUOTES, 'UTF-8') ?>">Заказать звонок</button><a class="btn-more" href="<?= $contacts['tel'] ?>"><?= $contacts['display'] ?></a></div>
</div></main>
