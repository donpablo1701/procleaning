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
    $src = '/img/services/uborka-posle-pereezda/'.$name.'.webp';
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
<nav class="mp-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Уборка после переезда</nav>
<div class="mp-split">
  <div>
    <p class="eyebrow">Частный мастер по клинингу</p>
    <h1>Уборка после переезда <span class="script"><span class="brush">в Слуцке</span></span></h1>
    <p class="mp-lead">Подготовлю квартиру или дом к заселению либо приведу прежнее жильё в порядок после вывоза вещей. Очищу кухню, санузел, полы и участки, которые раньше закрывала мебель. Согласуем уборку с датой переезда и доставки вещей.</p>
    <p class="svc-price"><?= $price('move_1') ?></p>
    <div class="about-cta"><button class="btn-order" type="button" data-open="call-modal" data-service="Уборка после переезда: первый экран">Заказать уборку</button><a class="btn-more" href="<?= htmlspecialchars($contacts['tel'], ENT_QUOTES, 'UTF-8') ?>">Позвонить</a></div>
  </div>
  <div class="mp-photo">
    <?php if (is_file(__DIR__.'/../img/services/uborka-posle-pereezda/hero.webp')): ?>
      <img class="svc-photo svc-photo-hero" src="/img/services/uborka-posle-pereezda/hero.webp" alt="Чистая светлая квартира перед заселением" width="976" height="1088" fetchpriority="high">
    <?php else: ?>
      <div class="svc-placeholder svc-hero-placeholder" role="img" aria-label="Место для главной иллюстрации уборки после переезда"><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 28 32 9l22 19v25H10z M24 53V35h16v18"/></svg><span>Фото уборки после переезда</span></div>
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

<!-- Состав и сценарии уборки при переезде. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-left"><h2>Что входит в уборку после переезда?</h2></div><div class="svc-rooms">
<article><?php $servicePhoto('living', 'Чистая освобождённая жилая комната', 'Жилые комнаты'); ?><div class="svc-room-body"><h3>Жилые комнаты</h3><ul><li>Удаление пыли с доступных поверхностей</li><li>Мытьё пола и плинтусов в местах, где стояла мебель</li><li>Протирка дверей, ручек и подоконников</li><li>Очистка доступных зеркал и стеклянных поверхностей</li></ul></div></article>
<article><?php $servicePhoto('kitchen', 'Чистая кухня квартиры перед заселением', 'Кухня'); ?><div class="svc-room-body"><h3>Кухня</h3><ul><li>Очистка столешницы, фартука и фасадов</li><li>Удаление бытового жира с доступных поверхностей</li><li>Мытьё раковины и смесителя</li><li>Очистка техники снаружи</li></ul></div></article>
<article><?php $servicePhoto('bathroom', 'Чистая ванная комната', 'Ванная и туалет'); ?><div class="svc-room-body"><h3>Ванная и туалет</h3><ul><li>Мытьё ванны или душевой кабины</li><li>Очистка раковины, смесителей и унитаза</li><li>Удаление доступного известкового налёта</li><li>Мытьё плитки, зеркал и пола</li></ul></div></article>
<article><?php $servicePhoto('hallway', 'Чистая прихожая с пустыми полками', 'Прихожая и хранение'); ?><div class="svc-room-body"><h3>Прихожая и хранение</h3><ul><li>Мытьё пола, плинтусов и дверей</li><li>Очистка доступных поверхностей в прихожей</li><li>Протирка ручек и выключателей</li><li>Очистка освобождённых полок по согласованию</li></ul></div></article>
</div><p class="svc-note">Конкретный перечень согласуем до начала работ. Очистку шкафов и техники внутри, остекление и сложные загрязнения обсуждаем при оценке.</p></div></section>
<section class="mp-section"><div class="wrap"><div class="section-heading-right"><h2>Когда пригодится моя помощь</h2></div><div class="mp-grid">
<article><div class="mp-card-heading"><span>01</span><h3>Перед заселением</h3></div><p>Подготовлю купленную или арендованную квартиру к завозу вещей. Удобнее убрать освобождённые участки до установки мебели.</p></article>
<article><div class="mp-card-heading"><span>02</span><h3>После выезда</h3></div><p>Пока вы заняты перевозкой вещей, приведу прежнее жильё в порядок перед передачей собственнику или покупателю.</p></article>
<article><div class="mp-card-heading"><span>03</span><h3>Между вывозом и доставкой мебели</h3></div><p>Если часть вещей уже перевезена, согласуем уборку освобождённых комнат и участков, пока к ним есть удобный доступ.</p></article>
</div></div></section>
<!-- Таблица ориентировочных цен и дополнительные услуги. -->
<section class="mp-section"><div class="wrap">
<div class="section-heading-left"><h2>Сколько стоит уборка после переезда?</h2></div>
<div class="svc-compact-prices"><p>Тарифы рассчитаны на уборку жилья перед заселением или после вывоза вещей. Состояние квартиры и дополнительные работы учитываю при предварительной оценке.</p>
<table class="svc-price-table"><thead><tr><th scope="col">Помещение</th><th scope="col">Стоимость</th></tr></thead><tbody>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="18" y="18" width="28" height="28" rx="2"/></svg><span>Однокомнатная квартира (до 35 м²)</span></div></th><td><?= $price('move_1') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="7" y="18" width="24" height="24" rx="2"/><rect x="34" y="18" width="23" height="36" rx="2" fill="#EEF6F0"/></svg><span>Двухкомнатная квартира (до 55 м²)</span></div></th><td><?= $price('move_2') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><rect x="6" y="7" width="23" height="23" rx="2"/><rect x="6" y="33" width="23" height="23" rx="2"/><rect x="32" y="7" width="26" height="49" rx="2" fill="#EEF6F0"/></svg><span>Трёхкомнатная квартира (до 75 м²)</span></div></th><td><?= $price('move_3') ?></td></tr>
<tr><th scope="row"><div class="svc-price-label"><svg class="price-tile-icon" viewBox="0 0 64 64" aria-hidden="true" fill="#D6E8DB" stroke="currentColor" stroke-width="2.2"><path d="M6 29 32 7l26 22M12 25v30h40V25"/><rect x="26" y="34" width="12" height="21" fill="white"/><rect x="16" y="29" width="8" height="10" fill="white"/><rect x="41" y="29" width="8" height="10" fill="white"/></svg><span>Частные дома и большие квартиры</span></div></th><td><?= $price('move_m2', 'руб./м²') ?></td></tr>
</tbody></table>
<p>Цены ориентировочные. Учитываю количество мебели, степень загрязнения, состояние кухни и сантехники, необходимость очистки шкафов и техники внутри. Окончательную стоимость называю до начала работ.</p>
<div class="svc-price-actions"><button class="btn-order" type="button" data-open="call-modal" data-service="Уборка после переезда: стоимость">Заказать уборку</button><a class="btn-more" href="/kalkulyator/">Рассчитать стоимость</a><a class="btn-more" href="/ceny/">Все цены</a></div>
<div class="svc-extra"><h3>Что можно заказать дополнительно</h3><ul>
<li><a href="/mojka-okon/">Мойка окон</a><strong>По договорённости</strong></li>
<li><a href="/himchistka-divanov/">Химчистка дивана</a><strong><?= $price('sofa_2') ?></strong></li>
<li><a href="/himchistka-kovrov/">Химчистка ковра</a><strong><?= $price('carpet_short', 'руб./м²') ?></strong></li>
<li><a href="/stirka-shtor-i-tyulya/">Стирка тюля</a><strong><?= $price('curtain_tulle', 'руб./окно') ?></strong></li>
<li><a href="/uborka-kuhni/">Очистка шкафов и техники внутри</a><strong>По договорённости</strong></li>
</ul></div>
</div></div></section>

<!-- Галерея: только реальные работы, до загрузки файлов — маркированные заглушки. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-right"><h2>Примеры выполненных уборок</h2></div>
<div class="works-grid" id="works-grid">
<?php
$galleryPending = false;
for ($n = 1; $n <= 8; $n++):
    $src = '/img/works/uborka-posle-pereezda/'.sprintf('%02d', $n).'.webp';
    $exists = is_file(__DIR__.'/..'.$src);
    $galleryPending = $galleryPending || !$exists;
    $alt = $exists ? 'Реальная фотография уборки после переезда — работа '.$n : 'Место для реальной фотографии работы '.$n;
    if (!$exists) $src = 'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="960" height="720" viewBox="0 0 960 720"><rect width="960" height="720" fill="#EEF6F0"/><g fill="#2F6B47" font-family="sans-serif" text-anchor="middle"><text x="480" y="350" font-size="54">Фото '.$n.'</text><text x="480" y="410" font-size="24">Тестовая заглушка</text></g></svg>');
    $safeSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
?>
<a class="works-tile" href="<?= $safeSrc ?>"><img src="<?= $safeSrc ?>" alt="<?= htmlspecialchars($alt, ENT_QUOTES, 'UTF-8') ?>" loading="lazy" decoding="async" width="640" height="480"><span class="works-zoom" aria-hidden="true">+</span></a>
<?php endfor; ?>
</div>
<?php if ($galleryPending): ?><p class="works-demo-note">Здесь появятся реальные фотографии выполненных работ. Сейчас показаны тестовые заглушки.</p><?php endif; ?>
<div class="svc-centered-copy"><h3>Подготовка жилья к передаче</h3><p>При приёмке проверьте кухню, сантехнику, полы за вывезенной мебелью и согласованные внутренние поверхности шкафов. Повреждения имущества фиксируйте отдельно от загрязнений.</p></div>
<dialog class="works-lightbox" id="works-lightbox" aria-label="Просмотр фотографий"><button class="works-close" type="button" aria-label="Закрыть">×</button><button class="works-prev" type="button" aria-label="Предыдущая фотография">‹</button><img class="works-full" alt=""><button class="works-next" type="button" aria-label="Следующая фотография">›</button><div class="works-count" aria-live="polite"></div></dialog>
</div></section>

<!-- Последовательность сотрудничества с частным мастером. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-left"><h2>Как проходит заказ уборки</h2></div>
<div class="svc-steps">
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 12h40v40H12z M12 24h40 M22 7v10 M42 7v10 M22 35h20"/></svg><span class="svc-step-num">01</span><h3>Обсуждаем задачу</h3><p>Расскажите о площади, состоянии жилья, оставшейся мебели и дате передачи ключей.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 28 32 9l22 19v25H10z M24 53V35h16v18"/></svg><span class="svc-step-num">02</span><h3>Согласуем объём</h3><p>Оцениваю загрязнения, доступность поверхностей и необходимый объём работ. Предварительная оценка в Слуцке бесплатна.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M32 8v48 M8 32h48 M15 15l34 34 M49 15 15 49"/></svg><span class="svc-step-num">03</span><h3>Провожу уборку</h3><p>Приезжаю сам со своей техникой и средствами. Привожу в порядок согласованные зоны, уделяю внимание освободившимся участкам и бытовым загрязнениям.</p></article>
<article><svg class="svc-icon" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12h44v30H28L16 53V42h-6z M20 23h24 M20 31h18"/></svg><span class="svc-step-num">04</span><h3>Принимаете работу</h3><p>Вы проверяете выполненную уборку, обсуждаем замечания по согласованному объёму. Оплата — после приёмки, без предоплаты.</p></article>
</div></div></section>

<!-- Личные принципы: особенности работы с одним мастером, без дублирования тарифов. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-right"><p class="eyebrow">Мои принципы</p><h2>Подготовка жилья к новой <span class="script"><span class="brush">жизни</span></span></h2></div>
<div class="mp-grid">
<article><div class="mp-card-heading"><span>01</span><h3>Личная ответственность</h3></div><p>Выполняю работы лично. Вы обсуждаете особенности квартиры непосредственно с мастером.</p></article>
<article><div class="mp-card-heading"><span>02</span><h3>Учёт материалов</h3></div><p>Подбираю средства с учётом состояния покрытий и мебели, оставшейся в квартире.</p></article>
<article><div class="mp-card-heading"><span>03</span><h3>Своё оборудование</h3></div><p>Занимаюсь клинингом с 2024 года. Для уборки привожу собственную технику и чистящие средства.</p></article>
</div></div></section>

<!-- Семь тематических вопросов и ответов; используются также в общей SEO-разметке. -->
<section class="mp-section mp-tint"><div class="wrap"><div class="section-heading-left"><h2>Частые вопросы об уборке после переезда</h2></div><div class="mp-faq">
<details class="faq-item"><summary><span class="q-num">1</span><span class="q-text">Что входит в уборку квартиры после переезда?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>При уборке после переезда очищаю полы, плинтусы, двери, подоконники и доступные поверхности, в том числе участки, которые раньше закрывала мебель. Привожу в порядок кухню, сантехнику и прихожую, удаляю доступные бытовые загрязнения. Мойку окон, внутреннюю очистку шкафов и бытовой техники согласуем отдельно с учётом состояния жилья.</p></div></details>
<details class="faq-item"><summary><span class="q-num">2</span><span class="q-text">Можно ли заказать уборку после переезда, если часть мебели ещё не вывезена?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Да, для уборки после переезда необязательно полностью освобождать квартиру. Очищаю доступные поверхности, полы и участки вокруг оставшейся мебели. Если необходимо передвинуть тяжёлые предметы или вымыть шкафы изнутри, обсудим это заранее. При наличии загрязнений на мягкой мебели можно дополнительно заказать <a href="/himchistka-divanov/">химчистку дивана</a>.</p></div></details>
<details class="faq-item"><summary><span class="q-num">3</span><span class="q-text">Входит ли очистка холодильника, духовки и шкафов изнутри в уборку после переезда?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>В стандартный объём уборки после переезда входит очистка доступных наружных поверхностей кухонной мебели и бытовой техники. Внутреннюю очистку холодильника, духовки и шкафов согласуем отдельно при оценке. Перед визитом желательно освободить полки и убрать продукты, а при необходимости разморозить холодильник. Подробнее об отдельных работах — на странице <a href="/uborka-kuhni/">уборки кухни</a>.</p></div></details>
<details class="faq-item"><summary><span class="q-num">4</span><span class="q-text">Когда лучше заказать уборку квартиры при переезде?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>В прежней квартире уборку удобнее проводить после вывоза вещей, но до передачи ключей собственнику или покупателю. В новом жилье желательно заказать клининг до доставки мебели, пока доступны полы, плинтусы и углы комнат. Если переезд проходит поэтапно, согласуем время визита и перечень освобождённых помещений.</p></div></details>
<details class="faq-item"><summary><span class="q-num">5</span><span class="q-text">Как подготовить квартиру к уборке после переезда?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Перед уборкой после переезда желательно освободить проходы, полы и рабочие поверхности от коробок, упаковки и личных вещей. Обеспечьте доступ к воде и электричеству, сообщите, какая мебель остаётся в помещении. Самостоятельно мыть полы и сантехнику не нужно. Перевозка мебели и вывоз крупного мусора не входят в базовую услугу.</p></div></details>
<details class="faq-item"><summary><span class="q-num">6</span><span class="q-text">Поможет ли уборка после выезда вернуть залог за арендованную квартиру?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Уборка после выезда помогает подготовить арендованную квартиру к передаче собственнику: очистить кухню, санузел, полы и места, где стояла мебель. Однако возврат залога зависит от условий договора аренды, состояния имущества и расчётов между сторонами. Клининг устраняет загрязнения, но не исправляет повреждения отделки или мебели, поэтому гарантировать возврат залога нельзя.</p></div></details>
<details class="faq-item"><summary><span class="q-num">7</span><span class="q-text">От чего зависят стоимость и продолжительность уборки после переезда?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Стоимость и продолжительность уборки после переезда зависят от площади квартиры или дома, количества оставшейся мебели, состояния кухни и санузла, степени загрязнения и дополнительных работ. Предварительная оценка в Слуцке бесплатна. Сообщите дату передачи ключей или доставки мебели, чтобы согласовать время визита. Окончательную цену называю до начала работ.</p></div></details>
</div><p class="svc-note"><a href="/voprosy-i-otvety/">Все вопросы и ответы о клининге</a></p></div></section>

<!-- Полноширинный полезный текст и тематическая перелинковка. -->
<section class="mp-section"><div class="wrap"><div class="section-heading-right"><h2>Как организовать клининг при переезде</h2></div><div class="svc-seo">
<h3>Согласуйте уборку с перевозкой вещей</h3><p>Определите, когда освободятся комнаты и когда приедут грузчики. Оставьте доступ к воде и электричеству, чтобы можно было выполнить согласованные работы до доставки мебели или передачи ключей.</p>
<h3>Какую уборку выбрать</h3><p>При обычных накопившихся бытовых загрязнениях подходит <a href="/generalnaya-uborka/">генеральная уборка</a>. Если остались следы отделочных работ, нужна <a href="/uborka-posle-remonta/">уборка после ремонта</a>. Для собственников, готовящих жильё к повторной сдаче, предусмотрена <a href="/uborka-posle-kvartirantov/">уборка после квартирантов</a>. Для регулярного ухода после заселения можно заказать <a href="/podderzhivayushchaya-uborka/">поддерживающую уборку</a>.</p>
<h3>Уборка перед переездом в Слуцке</h3><p>Занимаюсь клинингом с 2024 года. Приезжаю лично со своей техникой и средствами. Сообщите дату передачи ключей или доставки мебели, чтобы согласовать подходящее время. За пределы Слуцка выезжаю по индивидуальной договорённости.</p>
</div></div></section>
<?php require __DIR__.'/contact-cta.php'; ?>
</main>
