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
</main>
