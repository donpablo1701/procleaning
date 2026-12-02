<?php
if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
// Единый справочник тарифов: читаем значения без дублирования цен в PHP.
$tariffs = [];
$source = file_get_contents(__DIR__.'/../data/prices.js');
preg_match_all('/^\s+(\w+):\s*(null|\d+(?:\.\d+)?),?\s*\/\//m', $source, $matches, PREG_SET_ORDER);
foreach ($matches as $match) $tariffs[$match[1]] = $match[2] === 'null' ? null : $match[2];
$price = static function ($key, $unit = 'руб.', $prefix = 'от ') use ($tariffs) {
    return isset($tariffs[$key]) ? $prefix.str_replace('.', ',', $tariffs[$key]).' '.$unit : 'По договорённости';
};
// Иллюстрация появляется автоматически после загрузки WebP в каталог услуги.
$servicePhoto = static function ($name, $alt, $label) {
    $src = '/img/services/podderzhivayushchaya-uborka/'.$name.'.webp';
    if (is_file(__DIR__.'/..'.$src)) {
        echo '<img class="svc-photo" src="'.htmlspecialchars($src, ENT_QUOTES, 'UTF-8').'" alt="'.htmlspecialchars($alt, ENT_QUOTES, 'UTF-8').'" width="800" height="450" loading="lazy" decoding="async">';
    } else {
        echo '<div class="svc-placeholder" role="img" aria-label="Место для фотографии: '.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'"><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 28 32 9l22 19v25H10z M24 53V35h16v18"/></svg><span>'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'</span></div>';
    }
};
?>
<main id="top" class="master-page service-page prices-page">

<!-- Первый экран и четыре утверждённых условия работы. -->
<section class="mp-section mp-hero"><div class="wrap">
<nav class="mp-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Поддерживающая уборка</nav>
<div class="mp-split">
  <div>
    <p class="eyebrow">Частный мастер по клинингу</p>
    <h1>Поддерживающая уборка квартир и домов <span class="script"><span class="brush">в Слуцке</span></span></h1>
    <p class="mp-lead">Помогу сохранить привычную чистоту без большой генеральной уборки: уберу пыль с доступных поверхностей, вымою полы, приведу в порядок кухню и санузел. Можно заказать разово или обсудить повторные визиты.</p>
    <p class="svc-price"><?= $price('regular_1') ?></p>
    <div class="about-cta"><button class="btn-order" type="button" data-open="call-modal" data-service="Поддерживающая уборка: первый экран">Заказать уборку</button><a class="btn-more" href="<?= htmlspecialchars($contacts['tel'], ENT_QUOTES, 'UTF-8') ?>">Позвонить</a></div>
  </div>
  <div class="mp-photo">
    <?php if (is_file(__DIR__.'/../img/services/podderzhivayushchaya-uborka/hero.webp')): ?>
      <img class="svc-photo svc-photo-hero" src="/img/services/podderzhivayushchaya-uborka/hero.webp" alt="Светлая чистая гостиная с аккуратно расставленной мебелью" width="976" height="1088" fetchpriority="high">
    <?php else: ?>
      <div class="svc-placeholder svc-hero-placeholder" role="img" aria-label="Место для главной иллюстрации поддерживающей уборки"><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 28 32 9l22 19v25H10z M24 53V35h16v18"/></svg><span>Фото поддерживающей уборки</span></div>
    <?php endif; ?>
    <?php require __DIR__.'/ratings.php'; ?>
  </div>
</div>
<div class="price-benefits">
  <span><svg class="price-icon" viewBox="0 0 64 64" aria-hidden="true" focusable="false" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 28 32 8l24 20v26H8z"/><rect x="22" y="29" width="25" height="28" rx="4" fill="white"/><path d="M27 36h15M27 43h4m5 0h6m-15 7h4m5 0h6"/></svg>Бесплатная оценка в Слуцке</span>
  <span><svg class="price-icon" viewBox="0 0 64 64" aria-hidden="true" focusable="false" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="16" width="48" height="36" rx="7"/><path d="m12 16 32-9 5 9"/><rect x="38" y="28" width="20" height="13" rx="4" fill="white"/><circle cx="45" cy="34.5" r="2" fill="currentColor"/><path d="m15 43 12-12" stroke-width="3"/></svg>Без предоплаты</span>
  <span><svg class="price-icon" viewBox="0 0 64 64" aria-hidden="true" focusable="false" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="15" y="7" width="35" height="50" rx="5"/><path d="M23 18h19M23 26h19M23 34h10"/><circle cx="45" cy="46" r="13" fill="white"/><path d="m38 46 5 5 9-10" fill="none"/></svg>Согласование цены заранее</span>
  <span><svg class="price-icon" viewBox="0 0 64 64" aria-hidden="true" focusable="false" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="14" width="49" height="32" rx="5"/><path d="M7 23h47M13 36h12"/><circle cx="46" cy="45" r="13" fill="white"/><path d="m39 45 5 5 9-10" fill="none"/></svg>Оплата после приёмки</span>
</div>
</div></section>

<!-- Состав обычной уборки по зонам и отдельные ограничения. -->
<section class="mp-section mp-tint"><div class="wrap">
<div class="section-heading-left"><h2>Что входит в поддерживающую уборку?</h2></div>
<div class="svc-rooms">
  <article><?php $servicePhoto('living', 'Светлая жилая комната с чистыми полами и мебелью', 'Жилые комнаты'); ?><div class="svc-room-body"><h3>Жилые комнаты</h3><ul><li>Убираю пыль с доступных открытых поверхностей и мебели</li><li>Протираю зеркала, подоконники, ручки и выключатели</li><li>Пылесошу доступные участки пола и ковров</li><li>Провожу влажную уборку пола</li></ul></div></article>
  <article><?php $servicePhoto('kitchen', 'Чистая кухня с аккуратными рабочими поверхностями и мойкой', 'Кухня'); ?><div class="svc-room-body"><h3>Кухня</h3><ul><li>Протираю столешницу, стол и доступные фасады</li><li>Очищаю мойку, смеситель и варочную поверхность от свежих загрязнений</li><li>Протираю наружные поверхности доступной бытовой техники</li><li>Пылесошу и мою пол</li></ul></div></article>
  <article><?php $servicePhoto('bathroom', 'Чистая ванная комната с раковиной и зеркалом', 'Ванная и туалет'); ?><div class="svc-room-body"><h3>Ванная и туалет</h3><ul><li>Очищаю раковину, унитаз, ванну или душевую зону</li><li>Протираю смесители, зеркало и доступные поверхности</li><li>Убираю обычные следы использования сантехники</li><li>Мою пол</li></ul></div></article>
  <article><?php $servicePhoto('hallway', 'Светлая прихожая с чистым полом и аккуратной обувной зоной', 'Прихожая и коридор'); ?><div class="svc-room-body"><h3>Прихожая и коридор</h3><ul><li>Удаляю пыль с открытых поверхностей</li><li>Протираю зеркало, доступные ручки и выключатели</li><li>Очищаю доступный пол, в том числе у входа</li><li>Провожу влажную уборку напольного покрытия</li></ul></div></article>
</div>
<p class="svc-note">Это ориентир для обсуждения заказа, а не обещание одинакового объёма для любого помещения. Точный перечень согласуем до начала уборки.</p>
<div class="svc-centered-copy"><h3>Когда подходит такой формат?</h3>
<p>Поддерживающая уборка полезна, когда квартира или дом в целом в порядке, но регулярно появляются пыль, следы приготовления пищи и обычные загрязнения на сантехнике и полу. Её можно заказать после генеральной уборки, перед приходом гостей или в период, когда на домашние дела не хватает времени.</p>
<p>Частота зависит от того, сколько людей живёт в доме, есть ли животные и как быстро загрязняются помещения. Можно начать с разового визита, а затем обсудить удобную периодичность. Фиксированный график или скидку за постоянные заказы заранее не обещаю — условия согласовываем индивидуально.</p>
<h3>Что требует отдельного согласования?</h3>
<p>Мойка окон и остекления, очистка духовки, холодильника и шкафов внутри, устранение застарелого жира и налёта, передвижение тяжёлой мебели и уборка после ремонта не относятся к обычному объёму поддерживающей уборки. Если такое нужно, расскажите заранее: подберём подходящую услугу и обсудим стоимость. При сильных накопившихся загрязнениях может больше подойти <a href="/generalnaya-uborka/">генеральная уборка</a>.</p>
</div>
</div></section>

<!-- Таблица ориентировочных цен и дополнительные услуги. -->
<section class="mp-section"><div class="wrap">
<div class="section-heading-right"><h2>Сколько стоит поддерживающая уборка?</h2></div>
<div class="svc-compact-prices"><p>Базовый объём — повседневная уборка доступных поверхностей, пола, кухни и санузла. Окна и глубокая очистка техники не включены.</p>
<table class="svc-price-table"><thead><tr><th scope="col">Помещение</th><th scope="col">Стоимость</th></tr></thead><tbody>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="18" y="18" width="28" height="28" rx="2"/></svg><span>Однокомнатная квартира (до 35 м²)</span></div></th><td><?= $price('regular_1') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="7" y="18" width="24" height="24" rx="2"/><rect x="34" y="18" width="23" height="36" rx="2" fill="#EEF6F0"/></svg><span>Двухкомнатная квартира (до 55 м²)</span></div></th><td><?= $price('regular_2') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="6" y="7" width="23" height="23" rx="2"/><rect x="6" y="33" width="23" height="23" rx="2"/><rect x="32" y="7" width="26" height="49" rx="2" fill="#EEF6F0"/></svg><span>Трёхкомнатная квартира (до 75 м²)</span></div></th><td><?= $price('regular_3') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><path d="M6 29 32 7l26 22M12 25v30h40V25"/><rect x="26" y="34" width="12" height="21" fill="white"/><rect x="16" y="29" width="8" height="10" fill="white"/><rect x="41" y="29" width="8" height="10" fill="white"/></svg><span>Частные дома и большие квартиры</span></div></th><td><?= $price('regular_m2', 'руб./м²') ?></td></tr>
</tbody></table>
<p>Цены ориентировочные. Площадь — только один из факторов: учитываю исходное состояние жилья, количество помещений и согласованный объём. Окончательную стоимость называю до начала работ.</p>
<div class="svc-price-actions"><button class="btn-order" type="button" data-open="call-modal" data-service="Поддерживающая уборка: стоимость">Заказать уборку</button><a class="btn-more" href="/kalkulyator/">Рассчитать стоимость</a><a class="btn-more" href="/ceny/">Все цены</a></div>
<div class="svc-extra"><h3>Что можно заказать дополнительно</h3><ul>
<li><a href="/mojka-okon/">Мойка одностворчатого окна</a><strong><?= $price('window_1') ?></strong></li>
<li><a href="/himchistka-divanov/">Химчистка дивана</a><strong><?= $price('sofa_2') ?></strong></li>
<li><a href="/himchistka-kovrov/">Химчистка ковра</a><strong><?= $price('carpet_short', 'руб./м²') ?></strong></li>
<li><a href="/stirka-shtor-i-tyulya/">Стирка тюля</a><strong><?= $price('curtain_tulle', 'руб./окно') ?></strong></li>
<li><a href="/uborka-kuhni/">Очистка кухни и техники внутри</a><strong>По договорённости</strong></li>
</ul></div>
</div></div></section>

<!-- Галерея: только реальные работы, до загрузки файлов — маркированные заглушки. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-left"><h2>Примеры выполненных уборок</h2></div>
<div class="works-grid" id="works-grid">
<?php
$galleryPending = false;
for ($n = 1; $n <= 8; $n++):
    $src = '/img/works/podderzhivayushchaya-uborka/'.sprintf('%02d', $n).'.webp';
    $exists = is_file(__DIR__.'/..'.$src);
    $galleryPending = $galleryPending || !$exists;
    $alt = $exists ? 'Реальная фотография поддерживающей уборки — работа '.$n : 'Место для реальной фотографии работы '.$n;
    if (!$exists) $src = 'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="960" height="720" viewBox="0 0 960 720"><rect width="960" height="720" fill="#EEF6F0"/><g fill="#2F6B47" font-family="sans-serif" text-anchor="middle"><text x="480" y="350" font-size="54">Фото '.$n.'</text><text x="480" y="410" font-size="24">Тестовая заглушка</text></g></svg>');
    $safeSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
?>
<a class="works-tile" href="<?= $safeSrc ?>"><img src="<?= $safeSrc ?>" alt="<?= htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async" width="640" height="480"><span class="works-zoom" aria-hidden="true">+</span></a>
<?php endfor; ?>
</div>
<?php if ($galleryPending): ?><p class="works-demo-note">Здесь появятся реальные фотографии выполненных работ. Сейчас показаны тестовые заглушки.</p><?php endif; ?>
<div class="svc-centered-copy"><h3>Как оценить результат?</h3><p>При поддерживающей уборке результат виден прежде всего на полу, открытых поверхностях, в кухонной зоне и на сантехнике. Старые пятна, повреждения покрытий и глубокие загрязнения оцениваем отдельно — обычный уход не всегда позволяет их устранить.</p></div>
<dialog class="works-lightbox" id="works-lightbox" aria-label="Просмотр фотографий"><button class="works-close" type="button" aria-label="Закрыть">×</button><button class="works-prev" type="button" aria-label="Предыдущая фотография">‹</button><img class="works-full" alt=""><button class="works-next" type="button" aria-label="Следующая фотография">›</button><div class="works-count" aria-live="polite"></div></dialog>
</div></section>

<!-- Последовательность сотрудничества с частным мастером. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-right"><h2>Как проходит заказ уборки</h2></div>
<div class="svc-steps">
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 12h40v40H12z M12 24h40 M22 7v10 M42 7v10 M22 35h20"/></svg><span class="svc-step-num">01</span><h3>Обсуждаем задачу</h3><p>Вы рассказываете о площади, состоянии комнат и удобной дате. Уточняем, нужна разовая уборка или повторные визиты.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 28 32 9l22 19v25H10z M24 53V35h16v18"/></svg><span class="svc-step-num">02</span><h3>Согласуем объём</h3><p>Уточняю перечень поверхностей и дополнительные задачи, называю окончательную цену. Предварительная оценка в Слуцке бесплатна.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M32 8v48 M8 32h48 M15 15l34 34 M49 15 15 49"/></svg><span class="svc-step-num">03</span><h3>Провожу уборку</h3><p>Приезжаю сам со своей техникой и средствами. Убираю согласованные зоны, не подменяя поддерживающий уход генеральной уборкой.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12h44v30H28L16 53V42h-6z M20 23h24 M20 31h18"/></svg><span class="svc-step-num">04</span><h3>Принимаете работу</h3><p>Вы проверяете выполненную уборку, обсуждаем замечания по согласованному объёму. Оплата — после приёмки, без предоплаты.</p></article>
</div></div></section>

<!-- Личные принципы: особенности работы с одним мастером, без дублирования тарифов. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-left"><p class="eyebrow">Мои принципы</p><h2>Чистота без лишних <span class="script"><span class="brush">хлопот</span></span></h2></div>
<div class="mp-grid">
<article><div class="mp-card-heading"><span>01</span><h3>Один знакомый мастер</h3></div><p>Работаю лично, без сменяющихся сотрудников. При повторном визите могу учитывать ранее согласованные особенности вашего дома.</p></article>
<article><div class="mp-card-heading"><span>02</span><h3>Деликатный уход</h3></div><p>Обращаю внимание на тип покрытия и состояние вещей. Не применяю агрессивную очистку там, где она может повредить материал.</p></article>
<article><div class="mp-card-heading"><span>03</span><h3>Своё оборудование</h3></div><p>Оказываю услуги клининга с 2024 года. Для регулярной уборки привожу собственную технику и чистящие средства.</p></article>
</div></div></section>

<!-- Семь тематических вопросов и ответов; используются также в общей SEO-разметке. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-right"><h2>Частые вопросы о поддерживающей уборке</h2></div><div class="mp-faq">
<details class="faq-item"><summary><span class="q-num">1</span><span class="q-text">Чем поддерживающая уборка отличается от генеральной?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Поддерживающая уборка предназначена для регулярного ухода за квартирой или домом: убираю пыль, мою полы, очищаю кухонные поверхности и сантехнику от свежих загрязнений. <a href="/generalnaya-uborka/">Генеральная уборка</a> предполагает более глубокую очистку, включая накопившийся жир, налёт и труднодоступные участки. Если жильё давно не убирали, лучше сначала обсудить генеральную уборку.</p></div></details>
<details class="faq-item"><summary><span class="q-num">2</span><span class="q-text">Как часто заказывать поддерживающую уборку квартиры или дома?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Поддерживающую уборку можно заказывать раз в неделю, раз в две недели или по мере необходимости. Подходящая периодичность зависит от количества жильцов, наличия домашних животных, частоты приготовления пищи и того, как быстро загрязняются полы и сантехника. Можно начать с разового визита, а затем согласовать удобную частоту уборки.</p></div></details>
<details class="faq-item"><summary><span class="q-num">3</span><span class="q-text">Можно ли заказать поддерживающую уборку один раз?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Да, поддерживающую уборку квартиры или дома можно заказать разово, без подписки и обязательства заказывать следующие визиты. Такой вариант подходит перед приходом гостей или когда не хватает времени на домашние дела. При оформлении заказа уточняем состояние помещения, необходимый перечень работ и удобную дату. Если потребуется регулярная уборка, обсудим её отдельно.</p></div></details>
<details class="faq-item"><summary><span class="q-num">4</span><span class="q-text">Входит ли мойка окон в поддерживающую уборку?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>В базовую стоимость поддерживающей уборки мойка окон не входит. В рамках обычного ухода протираю доступные подоконники и зеркала, а очистку оконных стёкол, рам и остекления можно заказать дополнительно. Стоимость <a href="/mojka-okon/">мойки окон</a> зависит от их количества и типа. Если хотите совместить обе услуги, сообщите об этом при заказе.</p></div></details>
<details class="faq-item"><summary><span class="q-num">5</span><span class="q-text">Входит ли удаление застарелого жира и налёта в поддерживающую уборку?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>При поддерживающей уборке кухни и санузла удаляю свежие загрязнения, обычные следы приготовления пищи и использования сантехники. Застарелый жир, стойкий известковый налёт, очистка духовки и шкафов изнутри требуют отдельного согласования. Если таких загрязнений много, может лучше подойти <a href="/generalnaya-uborka/">генеральная уборка</a>. Возможность безопасной очистки оцениваю с учётом состояния поверхностей.</p></div></details>
<details class="faq-item"><summary><span class="q-num">6</span><span class="q-text">Как подготовить квартиру к поддерживающей уборке?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Перед поддерживающей уборкой не нужно самостоятельно пылесосить, мыть полы или чистить сантехнику. По возможности освободите столешницы, подоконники и доступные участки пола от личных вещей, документов и хрупких предметов. Это поможет обеспечить доступ к поверхностям. О деликатных покрытиях и особых пожеланиях предупредите заранее. Необходимую технику и чистящие средства привожу с собой.</p></div></details>
<details class="faq-item"><summary><span class="q-num">7</span><span class="q-text">От чего зависит стоимость поддерживающей уборки квартиры или дома?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Стоимость поддерживающей уборки квартиры рассчитываю с учётом количества комнат, площади, исходного состояния жилья и согласованного перечня работ. Для частных домов и больших квартир предусмотрен ориентировочный тариф за квадратный метр. Дополнительные услуги оцениваю отдельно. Предварительная оценка в Слуцке бесплатна, окончательную цену согласуем до начала уборки. Оплата производится после приёмки работы.</p></div></details>
</div><p class="svc-note"><a href="/voprosy-i-otvety/">Все вопросы и ответы о клининге</a></p></div></section>

<!-- Полноширинный полезный текст и тематическая перелинковка. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-left"><h2>Регулярный уход за квартирой и домом в Слуцке</h2></div><div class="svc-seo">
<h3>Как поддерживать чистоту между визитами</h3><p>Свежие загрязнения обычно проще удалить, чем накопившиеся. Полезно протирать рабочие поверхности кухни после готовки, не оставлять воду на смесителях и регулярно убирать пыль с часто используемой мебели. Частота зависит от повседневной нагрузки на помещения. Подробнее — <a href="/blog/kak-chasto-ubirat-kvartiru/">как часто убирать квартиру</a>.</p>
<h3>Когда одной поддерживающей уборки мало</h3><p>Если жильё долго не убирали, в санузле образовались устойчивые отложения, а на кухне накопился жир, обычного визита может оказаться недостаточно. В таком случае разумнее начать с более глубокой уборки, а затем перейти на периодический уход. Отличия разобраны <a href="/blog/generalnaya-i-podderzhivayushchaya-uborka/">в сравнении двух видов уборки</a>.</p>
<h3>Как заказать уборку в Слуцке</h3><p>Я работаю с квартирами и частными домами в Слуцке. В пределах города предварительная оценка бесплатна, за пределы выезжаю по индивидуальной договорённости. Позвоните или оставьте заявку, укажите площадь, состояние помещений и желаемый объём. Подробнее <a href="/o-mastere/">обо мне</a> и <a href="/kontakty/">как связаться</a>.</p>
</div></div></section>
<?php require __DIR__.'/contact-cta.php'; ?>
</main>
