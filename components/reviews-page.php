<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
$esc = static function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
// Календарная дата Слуцка; относительные даты только для демонстрационных карточек.
$today = new DateTimeImmutable('today', new DateTimeZone('Europe/Minsk'));
?>
<main id="top" class="works-page reviews-page">
<section class="works-intro"><div class="wrap">
<nav class="works-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Отзывы клиентов</nav>
<p class="eyebrow">Мнения клиентов</p>
<h1>Отзывы об уборке и химчистке <span class="script"><span class="brush">в Слуцке</span></span></h1>
<p>Здесь можно ознакомиться с отзывами о моих клининговых услугах и переписками с клиентами.</p>
</div></section>
<!-- Скриншоты: пять в ряд на компьютере, два на телефоне. -->
<section class="works-gallery-section"><div class="wrap">
<div class="section-heading-right"><h2>Отзывы <span class="script">в переписках</span></h2></div>
<div class="works-grid review-screens" id="works-grid">
<?php for ($i=0;$i<max(10,count($reviewScreens));$i++):
$screen = $reviewScreens[$i] ?? null;
$src = $screen['src'] ?? 'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="900" viewBox="0 0 600 900"><rect width="600" height="900" fill="#EEF6F0"/><g fill="#2F6B47" font-family="sans-serif" text-anchor="middle"><text x="300" y="420" font-size="34">Скриншот '.($i+1).'</text><text x="300" y="470" font-size="24">Место для фото</text></g></svg>');
?>
<a class="works-tile" href="<?= $esc($src) ?>"><img src="<?= $esc($src) ?>" alt="<?= $esc($screen['alt'] ?? 'Заглушка скриншота '.($i+1)) ?>" width="600" height="900" loading="lazy" decoding="async"><span class="works-zoom" aria-hidden="true">+</span></a>
<?php endfor; ?>
</div>
</div></section>
<!-- Карточки отзывов: реальные даты фиксируются в data/reviews.php. -->
<section class="works-seo"><div class="wrap">
<div class="section-heading-left"><h2>Отзывы <span class="script">о моей работе</span></h2></div>
<p class="review-demo-note">Демонстрационные примеры карточек — не отзывы реальных клиентов.</p>
<div class="review-grid">
<?php foreach($reviews as $review):
$demo = $review['demo'] ?? true;
$date = $demo ? $today->modify('-'.(int)$review['days'].' days') : new DateTimeImmutable($review['date'],new DateTimeZone('Europe/Minsk'));
?>
<article class="review-card">
<h3><span class="review-service-label">Услуга:</span> <?= $esc($review['service']) ?></h3>
<p><?= $esc($review['text']) ?></p>
<div class="review-meta"><strong><?= $esc($review['name']) ?></strong><time datetime="<?= $date->format('Y-m-d') ?>"><?= $date->format('d.m.Y') ?></time></div>
</article>
<?php endforeach; ?>
</div></div></section>
<!-- Краткий текст о доверии и подходе мастера после отзывов. -->
<section class="works-gallery-section"><div class="wrap">
<div class="section-heading-right"><h2>Доверие, которое <span class="script">складывается годами</span></h2></div>
<p>Каждый второй клиент обращается ко мне по рекомендации знакомых, друзей или родственников. Для меня важно не просто выполнить уборку, а выстроить долгосрочные доверительные отношения, чтобы вы могли снова обратиться ко мне и с уверенностью рекомендовать мои услуги близким.</p>
<p>Заказывая уборку квартиры, дома или химчистку мебели в Слуцке, вы доверяете мне своё личное пространство. Я понимаю, насколько важно бережное отношение к вашему имуществу, соблюдение договорённостей и внимание к деталям. Моя задача — освободить ваше время, избавить от хлопот с уборкой и помочь создать комфортную обстановку дома.</p>
<p>В основе моей работы лежит человеческий подход: внимательно выслушать ваши пожелания, подобрать подходящий вариант уборки, заранее согласовать стоимость и выполнить работу на совесть. Именно поэтому я работаю без предоплаты — вы оплачиваете услугу после проверки результата.</p>
</div></section>
<section class="works-contact"><div class="wrap works-contact-row"><div>
<div class="section-heading-left"><h2>Обсудим <span class="script">вашу уборку?</span></h2></div>
<p>Расскажите, что нужно убрать. Бесплатно оценю объём работ и согласую стоимость. Также можно посмотреть <a href="/primery-rabot/">примеры работ</a> и узнать <a href="/o-mastere/">обо мне</a>.</p>
</div><div class="about-cta"><button class="btn-order" type="button" data-open="call-modal" data-service="Отзывы клиентов">Обсудить уборку</button></div></div></section>
  <dialog class="works-lightbox" id="works-lightbox" aria-label="Просмотр фотографий">
    <button class="works-close" type="button" aria-label="Закрыть">×</button>
    <button class="works-prev" type="button" aria-label="Предыдущая фотография">‹</button>
    <img class="works-full" alt="">
    <button class="works-next" type="button" aria-label="Следующая фотография">›</button>
    <div class="works-count" aria-live="polite"></div>
  </dialog>
<div class="wrap"><p>Условия сотрудничества и порядок приёмки работы описаны в разделе <a href="/voprosy-i-otvety/">«Вопросы и ответы»</a>.</p></div>
</main>
