<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
$esc = static function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
?>
<main id="top" class="works-page article-page"><div class="wrap">
<nav class="works-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / <a href="/blog/">Блог</a> / <?= $esc($articleTitle) ?></nav>
<article>
<img class="article-cover" src="<?= $esc($articleImage) ?>" alt="<?= $esc($articleAlt) ?>" width="1500" height="650" fetchpriority="high">
<h1><?= $esc($articleTitle) ?></h1>
<p class="article-byline">Автор: <a href="/o-mastere/">Вячеслав</a> · <time datetime="<?= $esc($articleDate) ?>"><?= date('d.m.Y',strtotime($articleDate)) ?></time></p>
<div class="article-body"><?php require $articleBody; ?></div>
</article>
<p>О стоимости, подготовке и условиях сотрудничества читайте в разделе <a href="/voprosy-i-otvety/">«Вопросы и ответы»</a>.</p>
<div class="article-bottom"><a class="btn-more" href="/blog/">Все статьи</a><a class="btn-order" href="/uslugi/">Посмотреть услуги</a></div>
</div></main>
