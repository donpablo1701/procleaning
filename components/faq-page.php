<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?>
<main id="top" class="works-page faq-page">
<section class="works-intro"><div class="wrap">
<nav class="works-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Вопросы и ответы</nav>
<p class="eyebrow">Перед заказом уборки</p>
<h1>Часто задаваемые вопросы <span class="script">о клининге</span></h1>
<p>Как проходит уборка, сколько она стоит и чего ожидать от результата? Собрал ответы на вопросы о сотрудничестве со мной, уходе за домом и профессиональной чистке. Выберите интересующую тему.</p>
</div></section>
<section class="works-gallery-section"><div class="wrap faq-topics">
<?php foreach ($faqGroups as $i => $group): ?>
<details class="faq-item faq-topic"<?= $i === 0 ? ' open' : '' ?>>
<summary><span class="q-num"><?= $i+1 ?></span><h2 class="q-text"><?= htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8') ?></h2><span class="topic-count"><?= count($group['items']) ?></span><span class="q-ic" aria-hidden="true"></span></summary>
<div class="faq-topic-body">
<?php foreach ($group['items'] as $j => [$question,$answer]): ?>
<article class="faq-answer-card"><h3><?= htmlspecialchars($question, ENT_QUOTES, 'UTF-8') ?></h3><p><?= $answer ?></p></article>
<?php endforeach; ?>
</div></details>
<?php endforeach; ?>
</div></section>
<section class="works-seo"><div class="wrap works-copy">
<div class="section-heading-left"><h2>Что важно знать перед заказом <span class="script">клининга</span></h2></div>
<p>При выборе уборки важно понимать не только стоимость, но и состав работ, особенности материалов и ожидаемый результат. Я работаю лично в Слуцке, привожу необходимое оборудование и согласовываю цену до начала работы. Оплата производится после проверки результата.</p>
<p>Если нужна помощь только с отдельным помещением или мебелью, необязательно заказывать комплексную уборку. Ознакомьтесь с <a href="/uslugi/">перечнем услуг</a>, а если предпочитаете справиться самостоятельно, в <a href="/blog/">блоге о клининге</a> собраны практические рекомендации по уходу за домом. Не нашли ответа на свой вопрос? Обсудим вашу ситуацию индивидуально.</p>
</div></section>
<?php require __DIR__.'/contact-cta.php'; ?>
</main>
