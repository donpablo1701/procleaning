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
    $src = '/img/services/uborka-posle-remonta/'.$name.'.webp';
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
<nav class="mp-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Уборка после ремонта</nav>
<div class="mp-split">
  <div>
    <p class="eyebrow">Частный мастер по клинингу</p>
    <h1>Уборка квартир и домов после ремонта <span class="script"><span class="brush">в Слуцке</span></span></h1>
    <p class="mp-lead">Подготовлю квартиру или дом к заселению после отделочных работ: соберу строительную пыль, очищу поверхности от следов ремонта и вымою полы. Объём очистки согласуем с учётом новой отделки.</p>
    <p class="svc-price"><?= $price('repair_1') ?></p>
    <div class="about-cta"><button class="btn-order" type="button" data-open="call-modal" data-service="Уборка после ремонта: первый экран">Заказать уборку</button><a class="btn-more" href="<?= htmlspecialchars($contacts['tel'], ENT_QUOTES, 'UTF-8') ?>">Позвонить</a></div>
  </div>
  <div class="mp-photo">
    <?php if (is_file(__DIR__.'/../img/services/uborka-posle-remonta/hero.webp')): ?>
      <img class="svc-photo svc-photo-hero" src="/img/services/uborka-posle-remonta/hero.webp" alt="Чистая светлая квартира с новой отделкой перед заселением" width="976" height="1088" fetchpriority="high">
    <?php else: ?>
      <div class="svc-placeholder svc-hero-placeholder" role="img" aria-label="Место для главной иллюстрации уборки после ремонта"><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 28 32 9l22 19v25H10z M24 53V35h16v18"/></svg><span>Фото уборки после ремонта</span></div>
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

<!-- Состав послеремонтной уборки по видам загрязнений. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-left"><h2>Что входит в уборку после ремонта?</h2></div><div class="svc-rooms">
<article><?php $servicePhoto('dust', 'Чистая пустая комната с новыми стенами и радиатором', 'Удаление строительной пыли'); ?><div class="svc-room-body"><h3>Удаление строительной пыли</h3><ul><li>Сбор пыли с доступных стен и потолков с учётом покрытия</li><li>Очистка подоконников, дверей и наличников</li><li>Удаление пыли с доступных радиаторов и плинтусов</li><li>Обеспыливание открытых поверхностей мебели</li></ul></div></article>
<article><?php $servicePhoto('traces', 'Чистый керамогранит и аккуратные швы после отделки', 'Очистка следов ремонта'); ?><div class="svc-room-body"><h3>Очистка следов ремонта</h3><ul><li>Удаление доступных остатков шпаклёвки и затирки</li><li>Очистка следов клея, скотча и краски после оценки</li><li>Подбор способа очистки под материал отделки</li><li>Проверка сложных загрязнений перед обработкой</li></ul></div></article>
<article><?php $servicePhoto('floors', 'Чистый новый пол и межкомнатные двери в пустой квартире', 'Полы и новая отделка'); ?><div class="svc-room-body"><h3>Полы и новая отделка</h3><ul><li>Сухая уборка напольных покрытий</li><li>Очистка углов и доступных стыков пола</li><li>Влажная уборка с учётом типа покрытия</li><li>Протирка доступных дверей и фурнитуры</li></ul></div></article>
<article><?php $servicePhoto('bathroom', 'Новая чистая ванная комната с плиткой и сантехникой', 'Кухня и санузел'); ?><div class="svc-room-body"><h3>Кухня и санузел</h3><ul><li>Удаление строительной пыли с рабочих поверхностей</li><li>Очистка доступных фасадов и плитки</li><li>Мытьё раковины, смесителей и сантехники</li><li>Очистка зеркал и пола</li></ul></div></article>
</div><p class="svc-note">Перечень работ согласуем при оценке с учётом материалов, доступности поверхностей и характера загрязнений.</p>
<div class="svc-centered-copy"><h3>Когда заказывать клининг после ремонта?</h3><p>После окончания чистовой отделки, перед завозом мебели или заселением. Услуга подходит и после косметического ремонта отдельных комнат, если пыль распространилась по жилью.</p><h3>Что обсуждаем отдельно?</h3><p>Мойку остекления, снятие застарелой защитной плёнки, очистку сложных следов монтажной пены и герметика согласуем при осмотре. Возможность удаления зависит от материала и состояния поверхности. Вывоз крупного строительного мусора не входит в базовую уборку; организуйте его до визита. Царапины, сколы и дефекты отделки требуют ремонта, а не клининга.</p></div></div></section>

<!-- Таблица ориентировочных цен и дополнительные услуги. -->
<section class="mp-section"><div class="wrap">
<div class="section-heading-right"><h2>Сколько стоит уборка после ремонта?</h2></div>
<div class="svc-compact-prices"><p>Стоимость зависит от площади и объёма строительных загрязнений. Перечень работ по остеклению и сложным следам отделки уточняю отдельно.</p>
<table class="svc-price-table"><thead><tr><th scope="col">Помещение</th><th scope="col">Стоимость</th></tr></thead><tbody>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="18" y="18" width="28" height="28" rx="2"/></svg><span>Однокомнатная квартира (до 35 м²)</span></div></th><td><?= $price('repair_1') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="7" y="18" width="24" height="24" rx="2"/><rect x="34" y="18" width="23" height="36" rx="2" fill="#EEF6F0"/></svg><span>Двухкомнатная квартира (до 55 м²)</span></div></th><td><?= $price('repair_2') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="6" y="7" width="23" height="23" rx="2"/><rect x="6" y="33" width="23" height="23" rx="2"/><rect x="32" y="7" width="26" height="49" rx="2" fill="#EEF6F0"/></svg><span>Трёхкомнатная квартира (до 75 м²)</span></div></th><td><?= $price('repair_3') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><path d="M6 29 32 7l26 22M12 25v30h40V25"/><rect x="26" y="34" width="12" height="21" fill="white"/><rect x="16" y="29" width="8" height="10" fill="white"/><rect x="41" y="29" width="8" height="10" fill="white"/></svg><span>Частные дома и большие квартиры</span></div></th><td><?= $price('repair_m2', 'руб./м²') ?></td></tr>
</tbody></table>
<p>Цены ориентировочные. Учитываю вид ремонта, количество строительной пыли, материалы отделки и сложность удаления пятен. Окончательную стоимость называю до начала работ.</p>
<div class="svc-price-actions"><button class="btn-order" type="button" data-open="call-modal" data-service="Уборка после ремонта: стоимость">Заказать уборку</button><a class="btn-more" href="/kalkulyator/">Рассчитать стоимость</a><a class="btn-more" href="/ceny/">Все цены</a></div>
<div class="svc-extra"><h3>Что можно заказать дополнительно</h3><ul>
<li><a href="/mojka-okon/">Мойка окон после ремонта</a><strong>По договорённости</strong></li>
<li><a href="/himchistka-divanov/">Химчистка дивана</a><strong><?= $price('sofa_2') ?></strong></li>
<li><a href="/himchistka-kovrov/">Химчистка ковра</a><strong><?= $price('carpet_short', 'руб./м²') ?></strong></li>
<li><a href="/stirka-shtor-i-tyulya/">Стирка тюля</a><strong><?= $price('curtain_tulle', 'руб./окно') ?></strong></li>
<li><a href="/uborka-kuhni/">Очистка шкафов и техники внутри</a><strong>По договорённости</strong></li>
</ul></div>
</div></div></section>

<!-- Галерея: только реальные работы, до загрузки файлов — маркированные заглушки. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-left"><h2>Примеры выполненных уборок</h2></div>
<div class="works-grid" id="works-grid">
<?php
$galleryPending = false;
for ($n = 1; $n <= 8; $n++):
    $src = '/img/works/uborka-posle-remonta/'.sprintf('%02d', $n).'.webp';
    $exists = is_file(__DIR__.'/..'.$src);
    $galleryPending = $galleryPending || !$exists;
    $alt = $exists ? 'Реальная фотография уборки после ремонта — работа '.$n : 'Место для реальной фотографии работы '.$n;
    if (!$exists) $src = 'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="960" height="720" viewBox="0 0 960 720"><rect width="960" height="720" fill="#EEF6F0"/><g fill="#2F6B47" font-family="sans-serif" text-anchor="middle"><text x="480" y="350" font-size="54">Фото '.$n.'</text><text x="480" y="410" font-size="24">Тестовая заглушка</text></g></svg>');
    $safeSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
?>
<a class="works-tile" href="<?= $safeSrc ?>"><img src="<?= $safeSrc ?>" alt="<?= htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async" width="640" height="480"><span class="works-zoom" aria-hidden="true">+</span></a>
<?php endfor; ?>
</div>
<?php if ($galleryPending): ?><p class="works-demo-note">Здесь появятся реальные фотографии выполненных работ. Сейчас показаны тестовые заглушки.</p><?php endif; ?>
<div class="svc-centered-copy"><h3>Как оценить результат?</h3><p>При приёмке обратите внимание на подоконники, верх дверных коробок, стыки пола и плинтусы. На этих участках часто остаётся мелкая пыль. Сложные следы отделки проверяем по согласованному перечню.</p></div>
<dialog class="works-lightbox" id="works-lightbox" aria-label="Просмотр фотографий"><button class="works-close" type="button" aria-label="Закрыть">×</button><button class="works-prev" type="button" aria-label="Предыдущая фотография">‹</button><img class="works-full" alt=""><button class="works-next" type="button" aria-label="Следующая фотография">›</button><div class="works-count" aria-live="polite"></div></dialog>
</div></section>

<!-- Последовательность сотрудничества с частным мастером. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-right"><h2>Как проходит заказ уборки</h2></div>
<div class="svc-steps">
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 12h40v40H12z M12 24h40 M22 7v10 M42 7v10 M22 35h20"/></svg><span class="svc-step-num">01</span><h3>Обсуждаем задачу</h3><p>Расскажите о площади, видах отделочных работ и дате их окончания. Фотографии помогут оценить загрязнения.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 28 32 9l22 19v25H10z M24 53V35h16v18"/></svg><span class="svc-step-num">02</span><h3>Согласуем объём</h3><p>Осматриваю отделку и сложные загрязнения, согласую перечень работ и окончательную цену. Предварительная оценка в Слуцке бесплатна.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M32 8v48 M8 32h48 M15 15l34 34 M49 15 15 49"/></svg><span class="svc-step-num">03</span><h3>Провожу уборку</h3><p>Приезжаю сам со своей техникой и средствами. Сначала собираю пыль, затем очищаю согласованные поверхности и провожу финальную влажную уборку.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12h44v30H28L16 53V42h-6z M20 23h24 M20 31h18"/></svg><span class="svc-step-num">04</span><h3>Принимаете работу</h3><p>Вы проверяете выполненную уборку, обсуждаем замечания по согласованному объёму. Оплата — после приёмки, без предоплаты.</p></article>
</div></div></section>

<!-- Личные принципы: особенности работы с одним мастером, без дублирования тарифов. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-left"><p class="eyebrow">Мои принципы</p><h2>Бережный уход за новой <span class="script"><span class="brush">отделкой</span></span></h2></div>
<div class="mp-grid">
<article><div class="mp-card-heading"><span>01</span><h3>Личная ответственность</h3></div><p>Выполняю работы лично. Вы обсуждаете особенности новой отделки непосредственно с мастером.</p></article>
<article><div class="mp-card-heading"><span>02</span><h3>Учёт материалов</h3></div><p>Подбираю способ очистки с учётом покрытия: плитка, ламинат, дерево и окрашенные стены требуют разного подхода.</p></article>
<article><div class="mp-card-heading"><span>03</span><h3>Своё оборудование</h3></div><p>Занимаюсь клинингом с 2024 года. Для уборки привожу собственную технику и чистящие средства.</p></article>
</div></div></section>

<!-- Семь тематических вопросов и ответов; используются также в общей SEO-разметке. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-right"><h2>Частые вопросы об уборке после ремонта</h2></div><div class="mp-faq">
<details class="faq-item"><summary><span class="q-num">1</span><span class="q-text">Когда лучше заказывать уборку квартиры после ремонта?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Уборку после ремонта лучше проводить после завершения всех пыльных и чистовых работ, когда краска, затирка и другие материалы высохли или набрали необходимую прочность согласно рекомендациям производителей. Желательно заказать клининг до завоза мебели и заселения. Если после уборки продолжатся сверление, шлифовка или резка материалов, строительная пыль снова осядет на поверхностях.</p></div></details>
<details class="faq-item"><summary><span class="q-num">2</span><span class="q-text">Чем уборка после ремонта отличается от генеральной уборки?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>При уборке после ремонта основное внимание уделяю удалению мелкой строительной пыли со стен, пола, дверей, радиаторов и других доступных поверхностей, а также безопасной очистке следов отделочных материалов. <a href="/generalnaya-uborka/">Генеральная уборка</a> направлена преимущественно на накопившиеся бытовые загрязнения, жир и известковый налёт. Способ послеремонтной очистки подбираю с учётом новой отделки.</p></div></details>
<details class="faq-item"><summary><span class="q-num">3</span><span class="q-text">Входит ли мойка окон в стоимость уборки после ремонта?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Мойку окон после ремонта согласовываем и оцениваем отдельно от базовой уборки квартиры или дома. На стёклах, рамах и подоконниках могут оставаться строительная пыль, следы краски, клея и защитной плёнки. Стоимость зависит от количества окон, доступности остекления и сложности загрязнений. Подробнее об услуге — на странице <a href="/mojka-okon/">мойки окон</a>.</p></div></details>
<details class="faq-item"><summary><span class="q-num">4</span><span class="q-text">Можно ли удалить следы краски, цемента и монтажной пены после ремонта?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>При уборке после ремонта оцениваю возможность удаления остатков краски, цементного раствора, шпаклёвки, клея и монтажной пены. Результат зависит от материала поверхности, состава загрязнения и степени его затвердевания. Подбираю способ обработки с учётом риска повреждения новой отделки. Полное удаление стойких следов не всегда возможно, а царапины и сколы требуют ремонта.</p></div></details>
<details class="faq-item"><summary><span class="q-num">5</span><span class="q-text">Нужно ли вывезти строительный мусор перед уборкой после ремонта?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Да, до начала послеремонтной уборки необходимо освободить помещение от крупных строительных отходов: мешков с раствором, обрезков плитки, гипсокартона и упаковки отделочных материалов. Вывоз такого мусора не входит в базовую стоимость клининга. Количество оставшихся мелких отходов обсуждаем при оценке, чтобы обеспечить доступ к полу и другим поверхностям.</p></div></details>
<details class="faq-item"><summary><span class="q-num">6</span><span class="q-text">Сколько времени занимает уборка квартиры или дома после ремонта?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Продолжительность уборки после ремонта зависит от площади жилья, количества строительной пыли, материалов отделки и сложности удаления засохших загрязнений. Даже небольшая квартира может потребовать значительного времени, если на поверхностях осталось много следов раствора или клея. Работаю лично, поэтому ориентировочный срок согласуем после оценки помещения и необходимого объёма работ.</p></div></details>
<details class="faq-item"><summary><span class="q-num">7</span><span class="q-text">Как подготовить квартиру к уборке после ремонта?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Перед уборкой после ремонта обеспечьте доступ к воде, электричеству и помещениям, которые необходимо очистить. Уберите крупный строительный мусор и сообщите, какие покрытия недавно уложены, окрашены или обработаны защитными составами. Если сохранились рекомендации производителей по уходу за новой отделкой, передайте их мне. Оборудование и чистящие средства привожу с собой.</p></div></details>
</div><p class="svc-note"><a href="/voprosy-i-otvety/">Все вопросы и ответы о клининге</a></p></div></section>

<!-- Полноширинный полезный текст и тематическая перелинковка. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-left"><h2>Как подготовить жильё к заселению после ремонта</h2></div><div class="svc-seo">
<h3>Почему строительную пыль собирают до мытья</h3><p>Мелкие частицы гипса и цемента оседают в стыках и на вертикальных поверхностях. Если сразу намочить большое количество пыли, могут появиться разводы и плотный налёт. Поэтому сначала важна сухая очистка. Подробнее — <a href="/blog/kak-ubrat-stroitelnuyu-pyl/">как убрать строительную пыль</a>.</p>
<h3>Как сохранить новую отделку</h3><p>Не все покрытия допускают одинаковое увлажнение или применение растворителей. До очистки важно выяснить тип материала и рекомендации производителя. Особого внимания требуют стёкла и профили: подробнее в статье <a href="/blog/kak-otmyt-okna-posle-remonta/">как отмыть окна после ремонта</a>.</p>
<h3>Заказ уборки в Слуцке</h3><p>Работаю в сфере клининга с 2024 года. Приезжаю со своей техникой и средствами. В Слуцке предварительная оценка бесплатна, выезд за город согласуем индивидуально. После заселения можно перейти на <a href="/podderzhivayushchaya-uborka/">поддерживающую уборку</a>. Дополнительные рекомендации — <a href="/blog/kak-ubrat-kvartiru-posle-remonta/">в статье об уборке после ремонта</a>.</p>
</div></div></section>
<?php require __DIR__.'/contact-cta.php'; ?>
</main>
