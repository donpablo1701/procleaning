<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
$esc = static function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
?>
<main id="top" class="works-page contacts-page">
<section class="works-intro"><div class="wrap">
<nav class="works-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Контакты</nav>
<h1>Контакты <span class="script">ProCleaning</span></h1>
<p>Свяжитесь со мной удобным способом. Проконсультирую, помогу подобрать услугу и оценить стоимость работ.</p>
</div></section>
<section class="contact-details"><div class="wrap">
<h2 class="contact-heading">Как со мной связаться</h2>
<div class="contact-cards">
<article class="contact-card">
<h3>Телефон и время работы</h3>
<a class="contact-number" href="<?= $esc($contacts['tel']) ?>"><?= $esc($contacts['display']) ?></a>
<p>Вячеслав, частный мастер</p>
<p>Ежедневно, время выполнения работ по договорённости.</p>
<button class="btn-order" type="button" data-open="call-modal" data-service="Контакты: заказать звонок">Заказать звонок</button>
</article>
<article class="contact-card">
<h3>Мессенджеры</h3>
<p>Напишите мне и приложите фотографии, если хотите уточнить объём работ.</p>
<div class="contact-messengers">
<a class="btn-more contact-viber" href="<?= $esc($contacts['viber']) ?>">Написать в Viber</a>
<?php if (!empty($contacts['telegram']) && rtrim($contacts['telegram'], '/') !== 'https://t.me'): ?>
<a class="btn-more contact-telegram" href="<?= $esc($contacts['telegram']) ?>">Написать в Telegram</a>
<?php else: ?>
<span class="btn-more contact-telegram contact-unavailable">Telegram — скоро</span>
<?php endif; ?>
</div>
</article>
</div></div></section>
<section class="contact-area"><div class="wrap"><h2 class="works-heading-right">География работы</h2><div class="contact-area-grid">
<!-- Интерактивная карта зоны обслуживания из Конструктора Яндекс Карт. -->
<div class="contact-map" id="contact-map"><script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Ad4c5b92c72890aa571a58731aa2db558c8b4872271f61a3f0e68681cbcf9e708&amp;width=100%25&amp;height=363&amp;lang=ru_RU&amp;scroll=true"></script></div>
<div class="contact-area-copy">
<h3>Выезд по Слуцку — бесплатно</h3>
<p>Работаю по всему Слуцку, включая частный сектор. В удобное для вас время по предварительной договорённости могу бесплатно приехать, оценить объём и сложность работ, проконсультировать и рассчитать стоимость услуг. Такой выезд ни к чему вас не обязывает.</p>
<h3>Выезд за пределы Слуцка</h3>
<p>Принимаю заказы в Слуцком районе, Солигорске и других населённых пунктах. Для предварительной оценки работ за пределами города условия выезда и компенсацию транспортных расходов обсуждаем индивидуально.</p>
<p>Чтобы сэкономить ваше время и избежать дополнительных расходов, предварительную консультацию и оценку стоимости можем провести по телефону или по фотографиям в мессенджере.</p>
</div>
</div></div></section>
<section class="contact-seo"><div class="wrap">
<h2 class="contact-heading">Как заказать уборку и химчистку в Слуцке</h2>
<p>Меня зовут Вячеслав. Я частный мастер по клинингу, занимаюсь уборкой с 2024 года. Лично выполняю уборку квартир и домов, мойку окон и химчистку мягкой мебели. Ознакомиться с направлениями работы можно в <a href="/uslugi/">каталоге услуг</a>.</p>
<p>Чтобы узнать стоимость клининга, расскажите, какое помещение нужно убрать, его примерную площадь и состояние. Для химчистки укажите вид мебели и характер загрязнений. При возможности пришлите фотографии. Консультация и выезд для оценки в пределах Слуцка бесплатны и ни к чему не обязывают. Стоимость согласовываем до начала работ, оплата — после приёмки результата.</p>
<p>Если вы хотите подробнее узнать об условиях сотрудничества, ознакомьтесь с информацией <a href="/o-mastere/">о мастере</a> и разделом <a href="/voprosy-i-otvety/">«Вопросы и ответы»</a>.</p>
</div></section>
</main>
