<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!-- НАЧАЛО: основное содержимое страницы. -->
<main id="top">
  <!-- НАЧАЛО: первый экран — заголовок, предложение и кнопки связи. -->
  <section class="hero">
    <div class="wrap">
      <div class="hero-text">
        <p class="tag"><span class="brush">делаю как для себя</span></p>
        <h1>Уборка квартир и&nbsp;домов <span class="city"><span class="brush">в Слуцке</span></span></h1>
        <p class="lead">Частный мастер, а не бригада. Приезжаю сам и называю цену до начала работы — она не меняется.</p>
        <ul class="points">
          <li><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5 L10 17 L19 7"/></svg><span><b>Без предоплаты</b> — оплата после того, как вы приняли работу</span></li>
          <li><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5 L10 17 L19 7"/></svg><span>Наличными или переводом</span></li>
          <li><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5 L10 17 L19 7"/></svg><span>Слуцк, выезд за город по договорённости</span></li>
        </ul>
        <div class="cta-row">
          <button class="btn btn-main" type="button" data-open="photo-modal">Пришлите фото — назову цену<small>займёт минуту</small></button>
          <a class="btn btn-ghost" href="<?= $contacts['tel'] ?>">Позвонить</a>
        </div>
      </div>

      <!-- Преимущества под первым экраном. -->
      <ul class="trust">
        <li><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="14" height="12" rx="2"/><path d="M16 10 L22 7 V17 L16 14"/></svg><span><b>Видео перед началом</b><br>отправляю вам — копия у обоих</span></li>
        <li><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4 V9 H8"/></svg><span><b>Не устроило — переделаю</b><br>бесплатно</span></li>
        <li><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3 H15 V7 L18 10 V20 H6 V10 L9 7 Z"/><path d="M9 14 H15"/></svg><span><b>Профессиональная химия</b><br>и техника — привожу с собой</span></li>
      </ul>
    </div>
  </section>
<!-- КОНЕЦ: первый экран. -->

  <!-- НАЧАЛО: услуги и стоимость. -->
  <section class="services" id="uslugi" aria-labelledby="svc-title">
    <div class="wrap">
      <div class="svc-head">
        <h2 id="svc-title">Услуги <span class="script">и стоимость</span></h2>
        <div class="svc-intro">
          <p>Цена зависит от площади, вида уборки и того, насколько всё загрязнено. Ниже — стартовые цены. Точную сумму назову по фото или после осмотра, и она уже не изменится.</p>
          <ul class="pills">
            <li><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h3l2-3h6l2 3h3v12H4z"/><circle cx="12" cy="13" r="3.5"/></svg>Расчёт по фото</li>
            <li><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Цена фиксируется до начала</li>
            <li><svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5 L10 17 L19 7"/></svg>Оплата после приёмки</li>
          </ul>
        </div>
      </div>

      <!-- Карточки услуг: копируйте целый li; id должен быть уникальным, data-service задаёт источник заявки. Для реальной страницы замените href и уберите data-page. -->
      <ul class="svc-list">
        <!-- Карточка: генеральная уборка. -->
        <li class="svc" id="generalnaya-uborka">
          <div class="svc-media"><svg aria-hidden="true" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11 L12 4 L21 11"/><path d="M5 10 V20 H19 V10"/><path d="M15 6 l1-2 1 2 2 1-2 1-1 2-1-2-2-1z"/></svg><span>[фото: генеральная уборка]</span></div>
          <div class="svc-body">
            <h3>Генеральная уборка</h3><p>Мойка обычных окон, рам и подоконников включена.</p>
            <p>Отмываю квартиру от пола до потолка. Убираю пыль на шкафах, карнизах и люстрах, мою двери, батареи, плинтусы и выключатели. Кухню и санузел отмываю от жира и налёта, двигаю лёгкую мебель, чтобы убрать под ней. Подходит, когда давно не убирались, перед праздником или приездом гостей.</p>
            <ul class="incl"><li>Все комнаты</li><li>Кухня</li><li>Санузел</li><li>Под мебелью</li></ul>
            <div class="svc-foot">
              <div class="price"><small>от</small><span class="brush" data-price="general_1" data-unit="руб." data-price-prefix="none">144 руб.</span></div>
              <div class="svc-btns">
                <button class="btn-order" type="button" data-open="call-modal" data-service="Генеральная уборка">Заказать</button>
                <a class="btn-more" href="/generalnaya-uborka" data-page>Подробнее</a>
              </div>
            </div>
          </div>
        </li>

        <!-- Карточка: поддерживающая уборка. -->
        <li class="svc flip" id="podderzhivayushchaya-uborka">
          <div class="svc-media"><svg aria-hidden="true" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/><path d="M9 15l2 2 4-4"/></svg><span>[фото: поддерживающая уборка]</span></div>
          <div class="svc-body">
            <h3>Поддерживающая уборка</h3>
            <p>Лёгкая регулярная уборка раз в неделю или раз в две недели. Протираю пыль, мою полы, привожу в порядок кухню и санузел, выношу мусор. Дома всегда чисто, а выходные остаются свободными. Удобно заказать для пожилых родителей: договоримся по телефону, после уборки пришлю фото.</p>
            <ul class="incl"><li>Пыль и полы</li><li>Кухня</li><li>Санузел</li><li>Вынос мусора</li></ul>
            <div class="svc-foot">
              <div class="price"><small>от</small><span class="brush" data-price="regular_1" data-unit="руб." data-price-prefix="none">64 руб.</span></div>
              <div class="svc-btns">
                <button class="btn-order" type="button" data-open="call-modal" data-service="Поддерживающая уборка">Заказать</button>
                <a class="btn-more" href="/podderzhivayushchaya-uborka" data-page>Подробнее</a>
              </div>
            </div>
          </div>
        </li>

        <!-- Карточка: после ремонта. -->
        <li class="svc" id="uborka-posle-remonta">
          <div class="svc-media"><svg aria-hidden="true" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="10" height="6" rx="1"/><path d="M13 6h3a2 2 0 0 1 2 2v2H9v3"/><rect x="7" y="13" width="4" height="8" rx="1"/></svg><span>[фото: уборка после ремонта]</span></div>
          <div class="svc-body">
            <h3>Уборка после ремонта</h3>
            <p>Строительная пыль оседает везде, и обычной тряпкой её не убрать: она возвращается через день. Собираю пыль профессиональным пылесосом, отмываю следы краски, затирки, клея и шпаклёвки с пола, плитки, сантехники и подоконников. Снимаю защитную плёнку с окон и отмываю стёкла без разводов. После уборки можно сразу заезжать.</p>
            <ul class="incl"><li>Строительная пыль</li><li>Следы краски и клея</li><li>Окна и плёнка</li><li>Сантехника</li></ul>
            <div class="svc-foot">
              <div class="price"><small>от</small><span class="brush" data-price="repair_1" data-unit="руб." data-price-prefix="none">176 руб.</span></div>
              <div class="svc-btns">
                <button class="btn-order" type="button" data-open="call-modal" data-service="Уборка после ремонта">Заказать</button>
                <a class="btn-more" href="/uborka-posle-remonta" data-page>Подробнее</a>
              </div>
            </div>
          </div>
        </li>

        <!-- Карточка: частные дома. -->
        <li class="svc flip" id="uborka-domov">
          <div class="svc-media"><svg aria-hidden="true" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12L12 4l10 8"/><path d="M4 11v9h16v-9"/><path d="M10 20v-5h4v5"/><path d="M16 6V3h2v5"/></svg><span>[фото: частный дом]</span></div>
          <div class="svc-body">
            <h3>Частные дома и коттеджи</h3>
            <p>Убираю частные дома в Слуцке и районе: комнаты, кухню, санузлы, лестницы, веранду и прихожую. В доме грязи обычно больше, чем в квартире, потому что её приносят с улицы и с участка. Приезжаю со своим инвентарём, химией и техникой, вам ничего не нужно готовить.</p>
            <ul class="incl"><li>Комнаты и кухня</li><li>Лестницы</li><li>Веранда</li><li>Слуцк и район</li></ul>
            <div class="svc-foot">
              <div class="price"><small>от</small><span class="brush" data-price="regular_m2" data-unit="руб./м²" data-price-prefix="none">1,6 руб./м²</span></div>
              <div class="svc-btns">
                <button class="btn-order" type="button" data-open="call-modal" data-service="Уборка частного дома">Заказать</button>
                <a class="btn-more" href="/uborka-domov" data-page>Подробнее</a>
              </div>
            </div>
          </div>
        </li>

        <!-- Карточка: химчистка. -->
        <li class="svc" id="himchistka">
          <div class="svc-media"><svg aria-hidden="true" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11V8a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v3"/><path d="M2 13a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v5H2z"/><path d="M5 18v2M19 18v2"/></svg><span>[фото: химчистка дивана]</span></div>
          <div class="svc-body">
            <h3>Химчистка диванов</h3>
            <p>Чищу прямые и угловые диваны прямо у вас дома, никуда не нужно везти. Моющий пылесос вытягивает грязь из глубины ткани, парогенератор освежает обивку и убирает запахи. Перед чисткой проверяю, как ткань реагирует на средство, чтобы не испортить мебель.</p>
            <ul class="incl"><li>Прямые диваны</li><li>Угловые диваны</li><li>Обивка</li><li>Пятна и запахи</li></ul>
            <div class="svc-foot">
              <div class="price"><small>от</small><span class="brush" data-price="sofa_2" data-unit="руб." data-price-prefix="none">40 руб.</span></div>
              <div class="svc-btns">
                <button class="btn-order" type="button" data-open="call-modal" data-service="Химчистка диванов">Заказать</button>
                <a class="btn-more" href="/himchistka-divanov" data-page>Подробнее</a>
              </div>
            </div>
          </div>
        </li>

        <!-- Карточка: мойка окон. -->
        <li class="svc flip" id="mojka-okon">
          <div class="svc-media"><svg aria-hidden="true" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M12 3v18M4 12h16"/><path d="M7 7l2-2M15 15l2-2"/></svg><span>[фото: мойка окон]</span></div>
          <div class="svc-body">
            <h3>Мойка окон</h3>
            <p>Мою стёкла с двух сторон, рамы, уплотнители, подоконники и откосы. Работаю специальным инвентарём, поэтому после мойки не остаётся разводов и ворсинок. Можно заказать вместе с балконом или лоджией, а также сезонную мойку весной и осенью.</p>
            <ul class="incl"><li>Стёкла с двух сторон</li><li>Рамы</li><li>Подоконники</li><li>Балкон</li></ul>
            <div class="svc-foot">
              <div class="price"><small>от</small><span class="brush" data-price="window_min" data-unit="руб." data-price-prefix="none">32 руб.</span></div>
              <div class="svc-btns">
                <button class="btn-order" type="button" data-open="call-modal" data-service="Мойка окон">Заказать</button>
                <a class="btn-more" href="/mojka-okon" data-page>Подробнее</a>
              </div>
            </div>
          </div>
        </li>
      </ul>

      <div class="ptable-toggle">
        <!-- Кнопка раскрытия таблицы цен; связана с id ptable. -->
        <button class="btn-table" type="button" id="table-open" aria-expanded="false" aria-controls="ptable">
          <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M3 14h18M10 9v11"/></svg>
          <span class="t-label">Таблица цен</span>
          <svg class="chev" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
        </button>
      </div>

      <!-- НАЧАЛО: раскрывающийся прайс. Все тарифы редактируются в data/prices.js. -->
      <div class="ptable-wrap" id="ptable" hidden>
        <div class="ptable-head">
          <h3>Подробные цены</h3>
          <p>Цены стартовые. Итоговую сумму называю до начала работы, по фото или после осмотра, и она не меняется.</p>
        </div>
        <div class="ptable-scroll">
          <!-- Прайс: Генеральная уборка. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group" open>
            <summary>Генеральная уборка</summary>
            <table class="ptable" aria-label="Генеральная уборка"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Однокомнатная квартира (до 35 м²)</td><td class="p" data-price="general_1" data-unit="руб.">от 144 руб.</td></tr>
              <tr><td>Двухкомнатная квартира (до 55 м²)</td><td class="p" data-price="general_2" data-unit="руб.">от 216 руб.</td></tr>
              <tr><td>Трёхкомнатная квартира (до 75 м²)</td><td class="p" data-price="general_3" data-unit="руб.">от 288 руб.</td></tr>
              <tr><td>Частные дома и большие квартиры</td><td class="p" data-price="general_m2" data-unit="руб./м²">от 3,6 руб./м²</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Поддерживающая уборка. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Поддерживающая уборка</summary>
            <table class="ptable" aria-label="Поддерживающая уборка"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Однокомнатная квартира (до 35 м²)</td><td class="p" data-price="regular_1" data-unit="руб.">от 64 руб.</td></tr>
              <tr><td>Двухкомнатная квартира (до 55 м²)</td><td class="p" data-price="regular_2" data-unit="руб.">от 96 руб.</td></tr>
              <tr><td>Трёхкомнатная квартира (до 75 м²)</td><td class="p" data-price="regular_3" data-unit="руб.">от 128 руб.</td></tr>
              <tr><td>Частные дома и большие квартиры</td><td class="p" data-price="regular_m2" data-unit="руб./м²">от 1,6 руб./м²</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Уборка после ремонта. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Уборка после ремонта</summary>
            <table class="ptable" aria-label="Уборка после ремонта"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Однокомнатная квартира (до 35 м²)</td><td class="p" data-price="repair_1" data-unit="руб.">от 176 руб.</td></tr>
              <tr><td>Двухкомнатная квартира (до 55 м²)</td><td class="p" data-price="repair_2" data-unit="руб.">от 264 руб.</td></tr>
              <tr><td>Трёхкомнатная квартира (до 75 м²)</td><td class="p" data-price="repair_3" data-unit="руб.">от 352 руб.</td></tr>
              <tr><td>Частные дома и большие квартиры</td><td class="p" data-price="repair_m2" data-unit="руб./м²">от 4,4 руб./м²</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Уборка после переезда и квартирантов. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Уборка после переезда и квартирантов</summary>
            <table class="ptable" aria-label="Уборка после переезда и квартирантов"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Однокомнатная квартира (до 35 м²)</td><td class="p" data-price="move_1" data-unit="руб.">от 144 руб.</td></tr>
              <tr><td>Двухкомнатная квартира (до 55 м²)</td><td class="p" data-price="move_2" data-unit="руб.">от 216 руб.</td></tr>
              <tr><td>Трёхкомнатная квартира (до 75 м²)</td><td class="p" data-price="move_3" data-unit="руб.">от 288 руб.</td></tr>
              <tr><td>Частные дома и большие квартиры</td><td class="p" data-price="move_m2" data-unit="руб./м²">от 3,6 руб./м²</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Уборка частных домов и коттеджей. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Уборка частных домов и коттеджей</summary>
            <table class="ptable" aria-label="Уборка частных домов и коттеджей"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Генеральная уборка</td><td class="p" data-price="general_m2" data-unit="руб./м²">от 3,6 руб./м²</td></tr>
              <tr><td>Поддерживающая уборка</td><td class="p" data-price="regular_m2" data-unit="руб./м²">от 1,6 руб./м²</td></tr>
              <tr><td>Уборка после ремонта</td><td class="p" data-price="repair_m2" data-unit="руб./м²">от 4,4 руб./м²</td></tr>
              <tr><td>Уборка после переезда и квартирантов</td><td class="p" data-price="move_m2" data-unit="руб./м²">от 3,6 руб./м²</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Уборка кухни. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Уборка кухни</summary>
            <table class="ptable" aria-label="Уборка кухни"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Поддерживающая уборка кухни</td><td class="p" data-price="kitchen_regular" data-unit="руб.">от 40 руб.</td></tr>
              <tr><td>Генеральная уборка кухни</td><td class="p" data-price="kitchen_general" data-unit="руб.">от 80 руб.</td></tr>
              <tr><td>Полная уборка с чисткой шкафов и техники внутри</td><td class="p" data-price="kitchen_full" data-unit="руб.">от 144 руб.</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Уборка ванной и санузла. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Уборка ванной и санузла</summary>
            <table class="ptable" aria-label="Уборка ванной и санузла"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Поддерживающая уборка санузла</td><td class="p" data-price="bath_regular" data-unit="руб.">от 40 руб.</td></tr>
              <tr><td>Генеральная уборка санузла</td><td class="p" data-price="bath_general" data-unit="руб.">от 64 руб.</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Мойка окон и остекления. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Мойка окон и остекления</summary>
            <table class="ptable" aria-label="Мойка окон и остекления"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Одностворчатое окно</td><td class="p" data-price="window_1" data-unit="руб.">от 9,6 руб.</td></tr>
              <tr><td>Двустворчатое окно</td><td class="p" data-price="window_2" data-unit="руб.">от 19,2 руб.</td></tr>
              <tr><td>Трёхстворчатое окно</td><td class="p" data-price="window_3" data-unit="руб.">от 28,8 руб.</td></tr>
              <tr><td>Остекление балконов и лоджий</td><td class="p" data-price="window_balcony" data-unit="руб./м²">от 8 руб./м²</td></tr>
              <tr><td>Витрины и панорамное остекление</td><td class="p" data-price="window_shop" data-unit="руб./м²">от 8 руб./м²</td></tr>
              <tr><td>Минимальный заказ на мойку окон</td><td class="p" data-price="window_min" data-unit="руб." data-price-prefix="none">32 руб.</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Стирка штор и тюля. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Стирка штор и тюля</summary>
            <table class="ptable" aria-label="Стирка штор и тюля"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Снять, постирать и повесить тюль</td><td class="p" data-price="curtain_tulle" data-unit="руб./окно">от 20 руб./окно</td></tr>
              <tr><td>Снять, постирать и повесить шторы</td><td class="p" data-price="curtain_only" data-unit="руб./окно">от 28 руб./окно</td></tr>
              <tr><td>Комплексная стирка штор и тюля</td><td class="p" data-price="curtain_both" data-unit="руб./окно">от 40 руб./окно</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Химчистка диванов. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Химчистка диванов</summary>
            <table class="ptable" aria-label="Химчистка диванов"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Двухместный диван</td><td class="p" data-price="sofa_2" data-unit="руб.">от 40 руб.</td></tr>
              <tr><td>Трёхместный диван</td><td class="p" data-price="sofa_3" data-unit="руб.">от 56 руб.</td></tr>
              <tr><td>Угловой диван</td><td class="p" data-price="sofa_corner" data-unit="руб.">от 72 руб.</td></tr>
              <tr><td>Кожаный диван</td><td class="p" data-price="sofa_leather" data-unit="руб.">от 80 руб.</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Химчистка мягкой мебели. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Химчистка мягкой мебели</summary>
            <table class="ptable" aria-label="Химчистка мягкой мебели"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Кресло</td><td class="p" data-price="chair_arm" data-unit="руб.">от 20 руб.</td></tr>
              <tr><td>Стул</td><td class="p" data-price="chair" data-unit="руб.">от 12 руб.</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Химчистка матрасов. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Химчистка матрасов</summary>
            <table class="ptable" aria-label="Химчистка матрасов"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Односпальный матрас</td><td class="p" data-price="mattress_1" data-unit="руб.">от 40 руб.</td></tr>
              <tr><td>Двуспальный матрас</td><td class="p" data-price="mattress_2" data-unit="руб.">от 56 руб.</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Химчистка ковров и ковролина на дому. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Химчистка ковров и ковролина на дому</summary>
            <table class="ptable" aria-label="Химчистка ковров и ковролина на дому"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Ковёр с коротким ворсом</td><td class="p" data-price="carpet_short" data-unit="руб./м²">от 5,6 руб./м²</td></tr>
              <tr><td>Ковёр с длинным ворсом</td><td class="p" data-price="carpet_long" data-unit="руб./м²">от 7,2 руб./м²</td></tr>
              <tr><td>Ковролин</td><td class="p" data-price="carpet_floor" data-unit="руб./м²">от 6,4 руб./м²</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Уборка офисов и магазинов. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Уборка офисов и магазинов</summary>
            <table class="ptable" aria-label="Уборка офисов и магазинов"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Разовая поддерживающая уборка офиса или магазина</td><td class="p" data-price="office_once" data-unit="руб./м²">от 1,6 руб./м²</td></tr>
              <tr><td>Регулярная уборка офиса или магазина</td><td class="p" data-price="office_regular" data-unit="руб./м²">от 1,2 руб./м²</td></tr>
              <tr><td>Генеральная уборка офиса или магазина</td><td class="p" data-price="office_general" data-unit="руб./м²">от 3,6 руб./м²</td></tr>
              <tr><td>Уборка офиса или магазина после ремонта</td><td class="p" data-price="office_repair" data-unit="руб./м²">от 4,4 руб./м²</td></tr>
            </tbody></table>
          </details>
          <!-- Прайс: Уборка территорий. Цены подставляются по ключам из data/prices.js. -->
          <details class="price-group">
            <summary>Уборка территорий</summary>
            <table class="ptable" aria-label="Уборка территорий"><thead><tr><th scope="col">Услуга</th><th scope="col" class="p">Цена</th></tr></thead><tbody>
              <tr><td>Разовая уборка территории</td><td class="p" data-price="territory_once" data-unit="руб.">По договорённости</td></tr>
              <tr><td>Регулярная уборка территории</td><td class="p" data-price="territory_regular" data-unit="руб.">По договорённости</td></tr>
            </tbody></table>
          </details>

        </div>
        <div class="ptable-foot">
          <button class="btn-order" type="button" data-open="call-modal" data-service="Из таблицы цен">Рассчитать мою уборку</button>
          <button class="btn-more" type="button" id="table-close">Скрыть таблицу</button>
        </div>
      </div>
    </div>
  </section>
<!-- КОНЕЦ: услуги и прайс. -->

  <!-- НАЧАЛО: преимущества мастера. -->
  <section class="why" id="pochemu" aria-labelledby="why-title">
    <div class="wrap">
      <h2 class="sec-title" id="why-title">Почему <span class="script">выбирают меня</span></h2>
      <ul class="why-grid">
        <li class="why-card reveal">
          <span class="why-ic"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg></span>
          <div><h3>Приезжаю сам</h3><p>Не бригада и не случайный сотрудник. Вы заранее знаете, кто придёт к вам домой и кто отвечает за результат.</p></div>
        </li>
        <li class="why-card reveal">
          <span class="why-ic"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>
          <div><h3>Цена до начала работы</h3><p>Называю сумму по фото или после осмотра. После этого она не меняется, даже если работы оказалось больше.</p></div>
        </li>
        <li class="why-card reveal">
          <span class="why-ic"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="13" rx="2"/><path d="M2 10h20M6 15h4"/></svg></span>
          <div><h3>Без предоплаты</h3><p>Платите, когда приняли работу. Наличными или переводом, как вам удобнее.</p></div>
        </li>
        <li class="why-card reveal">
          <span class="why-ic"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="14" height="12" rx="2"/><path d="M16 10 L22 7 V17 L16 14"/></svg></span>
          <div><h3>Видео перед уборкой</h3><p>Снимаю короткое видео комнат при вас и сразу отправляю вам. Так спокойнее обоим: всё видно, как было до начала.</p></div>
        </li>
        <li class="why-card reveal">
          <span class="why-ic"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4 V9 H8"/></svg></span>
          <div><h3>Переделаю бесплатно</h3><p>Если при приёмке что-то не понравилось, сразу исправлю. Без споров и доплат.</p></div>
        </li>
        <li class="why-card reveal">
          <span class="why-ic"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3 H15 V7 L18 10 V20 H6 V10 L9 7 Z"/><path d="M9 14 H15"/></svg></span>
          <div><h3>Своя химия и техника</h3><p>Профессиональные средства, моющий пылесос и парогенератор привожу с собой. Вам ничего не нужно покупать и готовить.</p></div>
        </li>
      </ul>
    </div>
  </section>
<!-- КОНЕЦ: преимущества. -->

  <!-- НАЧАЛО: о мастере — фотография, описание и кнопки. -->
  <section class="about" id="o-mastere" aria-labelledby="about-title">
    <div class="wrap">
      <div class="about-card reveal">
        <div class="about-media has-img"><img src="img/master-976.webp" srcset="img/master-600.webp 600w, img/master-976.webp 976w" sizes="(min-width: 860px) 520px, calc(100vw - 56px)" alt="Мастер в перчатках протирает столешницу микрофиброй, рядом моющий пылесос и чистящие средства" width="976" height="1088" loading="lazy" decoding="async"><?php require __DIR__ . '/ratings.php'; ?></div>
        <div class="about-body">
          <p class="eyebrow">О мастере</p>
          <h2 id="about-title">Меня зовут <span class="script"><span class="brush">Вячеслав</span></span></h2>
          <p>Я убираю сам, без бригады и помощников, поэтому за каждый угол отвечаю лично. Занимаюсь клинингом с 2024 года. <mark>Почти все, кто заказал у меня один раз, потом обращались снова</mark> и советовали знакомым.</p>
          <p>К каждому новому клиенту подхожу так же: <mark>дотошно и без спешки</mark>, и обычно <mark>делаю чуть больше, чем договорились</mark>. Перед работой спрошу, что для вас важно, и сделаю так, как удобно вам.</p>
          <p><mark>Не гонюсь за деньгами</mark> и не накручиваю цену. Называю <mark>справедливую цену</mark> за реальный объём работы, не возьму лишнего, а если при оплате вы ошиблись — верну разницу. Технику и профессиональную химию покупаю сам, на инструменте не экономлю.</p>
          <blockquote class="quote">«Если взялся — нужно делать как следует»</blockquote>
          <div class="about-cta">
            <button class="btn-order" type="button" data-open="call-modal" data-service="Блок «О мастере»">Заказать уборку</button>
            <a class="btn-more" href="/o-mastere/">Подробнее</a>
          </div>
        </div>
      </div>
    </div>
  </section>
<!-- КОНЕЦ: о мастере. -->

  <!-- НАЧАЛО: кому подходят услуги. -->
  <section class="whom" id="dlya-kogo" aria-labelledby="whom-title">
    <div class="wrap">
      <div class="whom-band reveal">
        <h2 class="whom-title" id="whom-title">Кому пригодится <span class="script"><span class="brush">клининг</span></span></h2>
        <ul class="whom-grid">
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="10" height="6" rx="1"/><path d="M13 6h3a2 2 0 0 1 2 2v2H9v3"/><rect x="7" y="13" width="4" height="8" rx="1"/></svg></span><span><b>После ремонта</b>пыль, краска, затирка</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/></svg></span><span><b>При переезде</b>въезд в чистое жильё</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><span><b>Нет времени</b>выходные — на себя и семью</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 1 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg></span><span><b>Пожилым родителям</b>закажите из другого города</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="15" r="4"/><path d="M10.8 12.2 20 3M17 6l3 3M15 8l2 2"/></svg></span><span><b>Арендодателям</b>уборка между жильцами</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 12v9H4v-9"/><rect x="2" y="7" width="20" height="5"/><path d="M12 21V7M12 7H7.5a2.5 2.5 0 1 1 0-5C11 2 12 7 12 7zM12 7h4.5a2.5 2.5 0 1 0 0-5C13 2 12 7 12 7z"/></svg></span><span><b>Перед праздником</b>и приездом гостей</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="4" cy="8" r="2"/><path d="M8 14c0-2 1.5-4 3.5-4S15 12 15 14c0 2.5 2 3 2 5a2 2 0 0 1-2 2c-1.5 0-2-1-3.5-1S9.5 21 8 21a2 2 0 0 1-2-2c0-2 2-2.5 2-5z"/></svg></span><span><b>Семьям с детьми и животными</b>шерсть, пятна на диване</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l1-5h16l1 5"/><path d="M4 9v11h16V9"/><path d="M3 9h18M9 20v-6h6v6"/></svg></span><span><b>Офисам и магазинам</b>без штатной уборщицы</span></li>
          <li><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11 L12 4 L21 11"/><path d="M5 10 V20 H19 V10"/><path d="M9 15h6"/></svg></span><span><b>Перед продажей</b>квартира выглядит лучше на показе</span></li>
          <li class="whom-own"><button type="button" data-open="call-modal" data-title="Оставить заявку" data-service="Кому пригодится: свой случай"><span class="w-ic"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span><span><b>Ваш случай</b>опишите задачу — подскажу и назову цену</span></button></li>
        </ul>
      </div>
    </div>
  </section>
<!-- КОНЕЦ: кому подходят услуги. -->

  <!-- НАЧАЛО: этапы заказа. -->
  <section class="steps" id="kak-zakazat" aria-labelledby="steps-title">
    <div class="wrap">
      <h2 class="sec-title steps-head" id="steps-title">Как <span class="script">заказать уборку</span></h2>
      <ol class="steps-list reveal">
        <li>
          <span class="st-num">1</span>
          <h3>Напишите или пришлите фото</h3>
          <p>В Viber, Telegram, по телефону или через форму на сайте.</p>
        </li>
        <li>
          <span class="st-num">2</span>
          <h3>Называю цену</h3>
          <p>По фото или после осмотра. Договариваемся о дне и времени, цена больше не меняется.</p>
        </li>
        <li>
          <span class="st-num">3</span>
          <h3>Приезжаю и убираю</h3>
          <p>Снимаю видео перед началом, работаю своей химией и техникой.</p>
        </li>
        <li>
          <span class="st-num">4</span>
          <h3>Принимаете и платите</h3>
          <p>Проверяем вместе, если что-то не так — переделаю. Наличными или переводом.</p>
        </li>
      </ol>
      <div class="steps-cta">
        <button class="btn btn-main" type="button" data-open="photo-modal">Пришлите фото — назову цену<small>это шаг 1</small></button>
      </div>
    </div>
  </section>
<!-- КОНЕЦ: этапы заказа. -->

  <!-- НАЧАЛО: портфолио — карусель проектов и фотографий до/после. -->
  <section class="ba" id="raboty" aria-labelledby="ba-title">
    <div class="wrap">
      <h2 class="sec-title" id="ba-title">До и после: <span class="script">мои работы</span></h2>
      <div class="ba-carousel" id="ba" aria-roledescription="карусель">
        <div class="ba-viewport">
          <div class="ba-track">
        <!-- Проект 1: кухня. -->
        <article class="ba-card" aria-roledescription="слайд" aria-label="Проект 1 из 5: Генеральная уборка кухни">
          <div class="ba-photos">
            <div class="ba-slides">
              <!-- КАК ДОБАВИТЬ ФОТО: скопируйте строку <figure class="ba-slide">…</figure> ниже нужной.
                   Метка «До»: class="ph before" и <span class="ba-tag before">До</span>.
                   Метка «После»: class="ph after" и <span class="ba-tag after">После</span>.
                   Вместо заглушки <div class="ph …">…</div> поставьте <img src="…" alt="…" class="ba-img">.
                   Точки под фото: добавьте <span></span> в .ba-pips (по одной на каждое фото). Скрипт сам учтёт новое количество. -->
              <figure class="ba-slide is-on"><div class="ph before"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «до» №1: кухня]</span></div><span class="ba-tag before">До</span></figure>
              <figure class="ba-slide"><div class="ph after"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «после» №1: кухня]</span></div><span class="ba-tag after">После</span></figure>
            </div>
            <button class="ba-nav prev" type="button" aria-label="Предыдущее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></button>
            <button class="ba-nav next" type="button" aria-label="Следующее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg></button>
            <div class="ba-pips" aria-hidden="true"><span class="on"></span><span></span></div>
            <div class="ba-progress" aria-hidden="true"><i></i></div>
          </div>
          <div class="ba-review">
            <div class="phone"><div class="phone-screen"><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/></svg><span>[скриншот отзыва клиента из Viber или Telegram]</span></div></div>
            <p class="ba-cap">Отзыв клиента</p>
          </div>
          <div class="ba-body">
            <div class="ba-col ba-head"><h3>Генеральная уборка кухни</h3>
              <ul class="incl"><li>Кухня</li><li>Холодильник</li><li>Духовка</li><li>Вытяжка</li></ul></div>
            <div class="ba-col"><h4>Что было</h4><p>[коротко о состоянии до уборки].</p></div>
            <div class="ba-col"><h4>Что сделал</h4><p>[перечень работ, сколько времени заняло].</p></div>
          </div>
        </article>
        <!-- Проект 2: санузел. -->
        <article class="ba-card" aria-roledescription="слайд" aria-label="Проект 2 из 5: Уборка санузла">
          <div class="ba-photos">
            <div class="ba-slides">
              <!-- КАК ДОБАВИТЬ ФОТО: скопируйте строку <figure class="ba-slide">…</figure> ниже нужной.
                   Метка «До»: class="ph before" и <span class="ba-tag before">До</span>.
                   Метка «После»: class="ph after" и <span class="ba-tag after">После</span>.
                   Вместо заглушки <div class="ph …">…</div> поставьте <img src="…" alt="…" class="ba-img">.
                   Точки под фото: добавьте <span></span> в .ba-pips (по одной на каждое фото). Скрипт сам учтёт новое количество. -->
              <figure class="ba-slide is-on"><div class="ph before"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «до» №1: санузел]</span></div><span class="ba-tag before">До</span></figure>
              <figure class="ba-slide"><div class="ph after"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «после» №1: санузел]</span></div><span class="ba-tag after">После</span></figure>
            </div>
            <button class="ba-nav prev" type="button" aria-label="Предыдущее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></button>
            <button class="ba-nav next" type="button" aria-label="Следующее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg></button>
            <div class="ba-pips" aria-hidden="true"><span class="on"></span><span></span></div>
            <div class="ba-progress" aria-hidden="true"><i></i></div>
          </div>
          <div class="ba-review">
            <div class="phone"><div class="phone-screen"><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/></svg><span>[скриншот отзыва клиента из Viber или Telegram]</span></div></div>
            <p class="ba-cap">Отзыв клиента</p>
          </div>
          <div class="ba-body">
            <div class="ba-col ba-head"><h3>Уборка санузла</h3>
              <ul class="incl"><li>Санузел</li><li>Налёт и ржавчина</li><li>Швы плитки</li></ul></div>
            <div class="ba-col"><h4>Что было</h4><p>[коротко о состоянии до уборки].</p></div>
            <div class="ba-col"><h4>Что сделал</h4><p>[перечень работ, сколько времени заняло].</p></div>
          </div>
        </article>
        <!-- Проект 3: квартира. -->
        <article class="ba-card" aria-roledescription="слайд" aria-label="Проект 3 из 5: Генеральная уборка квартиры">
          <div class="ba-photos">
            <div class="ba-slides">
              <!-- КАК ДОБАВИТЬ ФОТО: скопируйте строку <figure class="ba-slide">…</figure> ниже нужной.
                   Метка «До»: class="ph before" и <span class="ba-tag before">До</span>.
                   Метка «После»: class="ph after" и <span class="ba-tag after">После</span>.
                   Вместо заглушки <div class="ph …">…</div> поставьте <img src="…" alt="…" class="ba-img">.
                   Точки под фото: добавьте <span></span> в .ba-pips (по одной на каждое фото). Скрипт сам учтёт новое количество. -->
              <figure class="ba-slide is-on"><div class="ph before"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «до» №1: квартира]</span></div><span class="ba-tag before">До</span></figure>
              <figure class="ba-slide"><div class="ph after"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «после» №1: квартира]</span></div><span class="ba-tag after">После</span></figure>
            </div>
            <button class="ba-nav prev" type="button" aria-label="Предыдущее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></button>
            <button class="ba-nav next" type="button" aria-label="Следующее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg></button>
            <div class="ba-pips" aria-hidden="true"><span class="on"></span><span></span></div>
            <div class="ba-progress" aria-hidden="true"><i></i></div>
          </div>
          <div class="ba-review">
            <div class="phone"><div class="phone-screen"><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/></svg><span>[скриншот отзыва клиента из Viber или Telegram]</span></div></div>
            <p class="ba-cap">Отзыв клиента</p>
          </div>
          <div class="ba-body">
            <div class="ba-col ba-head"><h3>Генеральная уборка квартиры</h3>
              <ul class="incl"><li>Генеральная уборка</li><li>Окна</li><li>Под мебелью</li></ul></div>
            <div class="ba-col"><h4>Что было</h4><p>[коротко о состоянии до уборки].</p></div>
            <div class="ba-col"><h4>Что сделал</h4><p>[перечень работ, сколько времени заняло].</p></div>
          </div>
        </article>
        <!-- Проект 4: диван. -->
        <article class="ba-card" aria-roledescription="слайд" aria-label="Проект 4 из 5: Химчистка дивана">
          <div class="ba-photos">
            <div class="ba-slides">
              <!-- КАК ДОБАВИТЬ ФОТО: скопируйте строку <figure class="ba-slide">…</figure> ниже нужной.
                   Метка «До»: class="ph before" и <span class="ba-tag before">До</span>.
                   Метка «После»: class="ph after" и <span class="ba-tag after">После</span>.
                   Вместо заглушки <div class="ph …">…</div> поставьте <img src="…" alt="…" class="ba-img">.
                   Точки под фото: добавьте <span></span> в .ba-pips (по одной на каждое фото). Скрипт сам учтёт новое количество. -->
              <figure class="ba-slide is-on"><div class="ph before"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «до» №1: диван]</span></div><span class="ba-tag before">До</span></figure>
              <figure class="ba-slide"><div class="ph after"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «после» №1: диван]</span></div><span class="ba-tag after">После</span></figure>
            </div>
            <button class="ba-nav prev" type="button" aria-label="Предыдущее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></button>
            <button class="ba-nav next" type="button" aria-label="Следующее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg></button>
            <div class="ba-pips" aria-hidden="true"><span class="on"></span><span></span></div>
            <div class="ba-progress" aria-hidden="true"><i></i></div>
          </div>
          <div class="ba-review">
            <div class="phone"><div class="phone-screen"><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/></svg><span>[скриншот отзыва клиента из Viber или Telegram]</span></div></div>
            <p class="ba-cap">Отзыв клиента</p>
          </div>
          <div class="ba-body">
            <div class="ba-col ba-head"><h3>Химчистка дивана</h3>
              <ul class="incl"><li>Химчистка</li><li>Пятна</li><li>Запах</li></ul></div>
            <div class="ba-col"><h4>Что было</h4><p>[коротко о состоянии до уборки].</p></div>
            <div class="ba-col"><h4>Что сделал</h4><p>[перечень работ, сколько времени заняло].</p></div>
          </div>
        </article>
        <!-- Проект 5: после ремонта. -->
        <article class="ba-card" aria-roledescription="слайд" aria-label="Проект 5 из 5: Уборка после ремонта">
          <div class="ba-photos">
            <div class="ba-slides">
              <!-- КАК ДОБАВИТЬ ФОТО: скопируйте строку <figure class="ba-slide">…</figure> ниже нужной.
                   Метка «До»: class="ph before" и <span class="ba-tag before">До</span>.
                   Метка «После»: class="ph after" и <span class="ba-tag after">После</span>.
                   Вместо заглушки <div class="ph …">…</div> поставьте <img src="…" alt="…" class="ba-img">.
                   Точки под фото: добавьте <span></span> в .ba-pips (по одной на каждое фото). Скрипт сам учтёт новое количество. -->
              <figure class="ba-slide is-on"><div class="ph before"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «до» №1: после ремонта]</span></div><span class="ba-tag before">До</span></figure>
              <figure class="ba-slide"><div class="ph after"><svg aria-hidden="true" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16 L15 11 L6 19"/></svg><span>[фото «после» №1: после ремонта]</span></div><span class="ba-tag after">После</span></figure>
            </div>
            <button class="ba-nav prev" type="button" aria-label="Предыдущее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></button>
            <button class="ba-nav next" type="button" aria-label="Следующее фото"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg></button>
            <div class="ba-pips" aria-hidden="true"><span class="on"></span><span></span></div>
            <div class="ba-progress" aria-hidden="true"><i></i></div>
          </div>
          <div class="ba-review">
            <div class="phone"><div class="phone-screen"><svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/></svg><span>[скриншот отзыва клиента из Viber или Telegram]</span></div></div>
            <p class="ba-cap">Отзыв клиента</p>
          </div>
          <div class="ba-body">
            <div class="ba-col ba-head"><h3>Уборка после ремонта</h3>
              <ul class="incl"><li>После ремонта</li><li>Строительная пыль</li><li>Окна и плёнка</li></ul></div>
            <div class="ba-col"><h4>Что было</h4><p>[коротко о состоянии до уборки].</p></div>
            <div class="ba-col"><h4>Что сделал</h4><p>[перечень работ, сколько времени заняло].</p></div>
          </div>
        </article>
          </div>
        </div>
        <div class="ba-controls">
          <button class="ba-arrow" type="button" data-dir="-1" aria-label="Предыдущий проект"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></button>
          <div class="ba-dots"><button class="ba-dot on" type="button" aria-label="Проект 1" aria-current="true"></button><button class="ba-dot" type="button" aria-label="Проект 2"></button><button class="ba-dot" type="button" aria-label="Проект 3"></button><button class="ba-dot" type="button" aria-label="Проект 4"></button><button class="ba-dot" type="button" aria-label="Проект 5"></button></div>
          <button class="ba-arrow" type="button" data-dir="1" aria-label="Следующий проект"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg></button>
          <button class="ba-play" type="button" aria-pressed="false"><span class="i-pause"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg></span><span class="i-play"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M7 5l12 7-12 7z"/></svg></span><span class="pl-label">Пауза</span></button>
        </div>
      </div>
    </div>
  </section>
<!-- КОНЕЦ: портфолио. -->

  <!-- НАЧАЛО: FAQ — каждый details содержит вопрос summary и ответ faq-a. -->
  <section class="faq" id="voprosy" aria-labelledby="faq-title">
    <div class="wrap">
      <h2 class="sec-title" id="faq-title">Частые <span class="script">вопросы</span></h2>
      <div class="faq-grid">
        <div class="faq-col">
          <details class="faq-item">
            <summary><span class="q-num">1</span><span class="q-text">Сколько стоит уборка и от чего зависит цена?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>От площади, вида уборки и того, насколько всё загрязнено. Пришлите фото в Viber или Telegram — назову точную сумму. Договорились о цене — она больше не меняется, даже если работы окажется больше.</p></div>
          </details>
          <details class="faq-item">
            <summary><span class="q-num">2</span><span class="q-text">Нужна ли предоплата? Как оплатить?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>Предоплаты нет. Вы платите после того, как проверили и приняли работу. Наличными или переводом, как удобнее.</p></div>
          </details>
          <details class="faq-item">
            <summary><span class="q-num">3</span><span class="q-text">Нужно ли мне быть дома во время уборки?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>Как вам удобнее. Можно остаться дома или заняться своими делами. Если уйдёте, перед началом и после уборки отправлю вам видео, чтобы вы видели, что сделано.</p></div>
          </details>
          <details class="faq-item">
            <summary><span class="q-num">4</span><span class="q-text">А если что-то пропадёт или испортится?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>Перед уборкой при вас снимаю короткое видео комнат и сразу отправляю вам — так всё видно, как было до начала. Если по моей вине что-то повреждено, отвечаю за это сам.</p></div>
          </details>
        </div>
        <div class="faq-col">
          <details class="faq-item">
            <summary><span class="q-num">5</span><span class="q-text">Нужно ли покупать химию и инвентарь?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>Нет. Профессиональные средства, моющий пылесос, парогенератор и всё остальное привожу с собой. Если хотите, чтобы я пользовался вашими средствами, скажите заранее.</p></div>
          </details>
          <details class="faq-item">
            <summary><span class="q-num">6</span><span class="q-text">Что, если результат не понравится?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>Проверяем работу вместе. Если что-то не устроило, исправлю сразу и бесплатно.</p></div>
          </details>
          <details class="faq-item">
            <summary><span class="q-num">7</span><span class="q-text">Работаете в выходные и вечером?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>Работаю ежедневно. День и время подбираем вместе, под ваш график.</p></div>
          </details>
          <details class="faq-item">
            <summary><span class="q-num">8</span><span class="q-text">Выезжаете за пределы Слуцка?</span><span class="q-ic" aria-hidden="true"></span></summary>
            <div class="faq-a"><p>Работаю по всему Слуцку, включая частный сектор. Выезжаю на автомобиле в деревни, Слуцкий район и Солигорск. Любой выезд за город согласовываем отдельно: обсуждаем адрес, объём работ, время и стоимость. Это касается и клининга помещений, и уборки территории, снега и покоса травы.</p></div>
          </details>
        </div>
      </div>
      <div class="faq-more">
        <a class="btn-more" href="/voprosy-i-otvety/">Все вопросы и ответы</a>
        <button class="btn-order" type="button" data-open="call-modal" data-service="Блок «Частые вопросы»">Задать свой вопрос</button>
      </div>
    </div>
  </section>
<!-- КОНЕЦ: FAQ. -->
</main>
<!-- КОНЕЦ: основное содержимое. -->

