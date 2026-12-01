<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
$esc = static function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
$blogCards = $blogArticles;
if ($blogPreview) {
    while (count($blogCards) < $blogPreviewCount) $blogCards[] = null;
}
?>
<main id="top" class="works-page blog-page">
<section class="works-intro"><div class="wrap">
<nav class="works-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Блог</nav>
<p class="eyebrow">Полезные материалы</p>
<h1>Блог об уборке <span class="script">и чистоте</span></h1>
<p>Советы по уборке дома, уходу за мебелью и выбору клининговых услуг в Слуцке.</p>
</div></section>
<!-- Полноширинные карточки в пределах общего контейнера, зеркальное расположение на ПК. -->
<section class="works-gallery-section"><div class="wrap blog-list">
<?php foreach ($blogCards as $i => $article): ?>
<article class="blog-card">
<?php if ($article): ?>
<a class="blog-picture" href="/blog/<?= $esc($article['slug']) ?>/"><img src="<?= $esc($article['image']) ?>" alt="<?= $esc($article['alt']) ?>" width="800" height="450" loading="lazy" decoding="async"></a>
<div class="blog-copy">
<h2><a href="/blog/<?= $esc($article['slug']) ?>/"><?= $esc($article['title']) ?></a></h2>
<p><?= $esc($article['excerpt']) ?></p>
<a class="btn-order" href="/blog/<?= $esc($article['slug']) ?>/">Подробнее</a>
</div>
<?php else: ?>
<div class="blog-picture blog-placeholder" aria-hidden="true">Место для фотографии</div>
<div class="blog-copy">
<h2>Заголовок статьи <?= $i+1 ?></h2>
<p>Здесь будет краткое описание статьи.</p>
<button class="btn-order" type="button" disabled>Подробнее</button>
</div>
<?php endif; ?>
</article>
<?php endforeach; ?>
<?php if (!$blogCards): ?><p>Статьи скоро появятся.</p><?php endif; ?>
</div></section>
<!-- Информационный текст каталога блога. -->
<section class="blog-seo"><div class="wrap">
<h2>Полезные советы по уборке квартиры и уходу за домом</h2>
<p>В этом блоге я делюсь практическими рекомендациями по уборке квартир и домов, уходу за мягкой мебелью, коврами, окнами и домашним текстилем. Меня зовут Вячеслав, я частный мастер по клинингу в Слуцке. Здесь вы найдёте способы самостоятельной уборки и объяснения того, когда лучше обратиться за профессиональной помощью.</p>
<h3>Как поддерживать чистоту без лишних усилий</h3>
<p>Регулярный уход за поверхностями помогает избежать накопления сложных загрязнений. В статьях я рассказываю, <a href="/blog/kak-chasto-ubirat-kvartiru/">как часто нужно убирать квартиру</a>, чем отличается поддерживающая уборка от генеральной и в какой последовательности лучше очищать помещения. Отдельные материалы посвящены удалению кухонного жира, известкового налёта, нагара и строительной пыли после ремонта.</p>
<h3>Уход за мебелью, коврами и окнами</h3>
<p>При выборе способа очистки важно учитывать материал поверхности и рекомендации производителя. Даже привычные бытовые средства могут повредить чувствительную обивку или декоративное покрытие. В блоге можно узнать, <a href="/blog/kak-pochistit-divan/">как самостоятельно почистить диван</a>, ухаживать за коврами и шторами, удалять шерсть домашних животных и мыть окна без разводов.</p>
<h3>Когда стоит заказать профессиональный клининг в Слуцке</h3>
<p>Не каждое загрязнение требует профессиональной обработки. Однако при недостатке времени, сложных пятнах или необходимости провести генеральную уборку помощь мастера может быть удобным решением. Я также объясняю, <a href="/blog/skolko-stoit-uborka-kvartiry-v-slutske/">от чего зависит стоимость клининга</a> и <a href="/blog/kak-podgotovit-kvartiru-k-prihodu-klinera/">как подготовиться к приходу клинера</a>. Если самостоятельная уборка не подходит, ознакомьтесь с <a href="/uslugi/">перечнем моих клининговых услуг</a> и обсудите со мной необходимый объём работ.</p>
</div></section>
<div class="wrap"><p>Подробнее об условиях заказа, оплате и безопасности — в разделе <a href="/voprosy-i-otvety/">«Вопросы и ответы»</a>.</p></div>
<?php require __DIR__.'/contact-cta.php'; ?>
</main>
