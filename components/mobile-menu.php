<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!-- Mobile / tablet menu panel -->
<!-- Ссылки на разделы главной учитывают текущую страницу. -->
<!-- НАЧАЛО: мобильное меню и затемнение фона. -->
<div class="panel-overlay" id="m-overlay" hidden></div>
<nav class="panel" id="m-panel" aria-label="Меню" hidden>
  <div class="panel-head">
    <span class="logo"><b>ProCleaning</b></span>
    <button class="x" type="button" id="m-close" aria-label="Закрыть меню">
      <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
  </div>
  <div class="panel-body">
    <ul class="m-list">
      <li>
        <div class="m-parent"><a class="m-item" href="/uslugi/">Услуги</a><button class="m-item m-toggle" type="button" aria-label="Раскрыть: Услуги" aria-expanded="false" aria-controls="m-services"><svg class="chev" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button></div>
        <ul class="m-sub" id="m-services" hidden>
          <!-- Вложенные категории мобильного меню: раскрываются нажатием на всю строку. -->
          <li class="m-service-category">
            <details class="m-service-group">
              <summary>По видам уборки</summary>
              <ul class="m-service-links">
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#generalnaya-uborka">Генеральная уборка</a></li>
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#podderzhivayushchaya-uborka">Поддерживающая уборка</a></li>
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uborka-posle-remonta">Уборка после ремонта</a></li>
                <li><a href="/uborka-posle-pereezda" data-page>Уборка после переезда</a></li>
                <li><a href="/uborka-posle-pereezda" data-page>Уборка после квартирантов</a></li>
              </ul>
            </details>
          </li>
          <li class="m-service-category">
            <details class="m-service-group">
              <summary>По объектам уборки</summary>
              <ul class="m-service-links">
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uslugi">Уборка квартир</a></li>
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uborka-domov">Уборка домов и коттеджей</a></li>
                <li><a href="/uborka-kuhni" data-page>Уборка кухни</a></li>
                <li><a href="/uborka-sanuzla" data-page>Уборка санузла</a></li>
                <li><a href="/uborka-ofisov" data-page>Уборка офисов</a></li>
                <li><a href="/uborka-ofisov" data-page>Уборка магазинов</a></li>
              </ul>
            </details>
          </li>
          <li class="m-service-category">
            <details class="m-service-group">
              <summary>Мойка и стирка</summary>
              <ul class="m-service-links">
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon">Мойка окон</a></li>
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon">Мойка балконов и лоджий</a></li>
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon">Мойка витрин</a></li>
                <li><a href="/shtory" data-page>Стирка штор и тюля</a></li>
              </ul>
            </details>
          </li>
          <li class="m-service-category">
            <details class="m-service-group">
              <summary>Химчистка</summary>
              <ul class="m-service-links">
                <li><a href="/himchistka" data-page>Химчистка мягкой мебели</a></li>
                <li><a href="<?= !empty($isHome) ? '' : '/' ?>#himchistka">Химчистка диванов</a></li>
                <li><a href="/himchistka" data-page>Химчистка кресел и стульев</a></li>
                <li><a href="/himchistka" data-page>Химчистка матрасов</a></li>
                <li><a href="/himchistka" data-page>Химчистка ковров</a></li>
                <li><a href="/himchistka" data-page>Химчистка ковролина</a></li>
              </ul>
            </details>
          </li>
        </ul>
      </li>
      <li><a class="m-item" href="<?= !empty($isHome) ? '' : '/' ?>#table-open">Цены</a></li>
      <li><a class="m-item" href="/kalkulyator" data-page>Калькулятор</a></li>
      <li>
        <div class="m-parent"><a class="m-item" href="/o-mastere/">О мастере</a><button class="m-item m-toggle" type="button" aria-label="Раскрыть: О мастере" aria-expanded="false" aria-controls="m-about"><svg class="chev" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button></div>
        <ul class="m-sub" id="m-about" hidden>
          <li><a href="/o-mastere/">О мастере</a></li>
          <li><a href="/primery-rabot/">Примеры работ</a></li>
          <li><a href="/otzyvy/">Отзывы клиентов</a></li>
        </ul>
      </li>
      <li>
        <div class="m-parent"><a class="m-item" href="/blog/">Полезное</a><button class="m-item m-toggle" type="button" aria-label="Раскрыть: Полезное" aria-expanded="false" aria-controls="m-blog"><svg class="chev" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button></div>
        <ul class="m-sub" id="m-blog" hidden>
          <li><a href="/blog/">Блог</a></li>
          <li><a href="/voprosy-i-otvety/">Вопросы и ответы</a></li>
          <li><a href="/uborka-territorii/" data-page>Уборка территории</a></li>
          <li><a href="/pokos-travy/" data-page>Покос травы</a></li>
        </ul>
      </li>
      <li><a class="m-item" href="<?= !empty($isHome) ? '' : '/' ?>#kontakty">Контакты</a></li>
    </ul>
  </div>
  <div class="panel-foot">
    <div><a class="pf-phone" href="<?= $contacts['tel'] ?>"><?= $contacts['display'] ?></a><span class="hours">Ежедневно · время по договорённости</span></div>
    <div class="row">
      <a class="soc viber" href="<?= $contacts['viber'] ?>" aria-label="Написать в Viber"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8c-5 0-8.6 2.6-8.6 8.1 0 2.9 1 4.9 2.6 6.1v3.6l3.1-2.4c.9.2 1.9.3 2.9.3 5 0 8.6-2.6 8.6-7.6S17 2.8 12 2.8z"/><path d="M9.3 7.8c.4-.4 1-.4 1.3.1l.6 1c.2.4.1.8-.2 1.1l-.4.3c.4 1 1.2 1.8 2.2 2.2l.3-.4c.3-.3.7-.4 1.1-.2l1 .6c.5.3.5.9.1 1.3l-.5.5c-.6.6-1.6.7-2.4.3-1.6-.8-2.9-2.1-3.7-3.7-.4-.8-.3-1.8.3-2.4z" fill="#FFFFFF" stroke="none"/></svg></a>
      <a class="soc tg" href="<?= $contacts['telegram'] ?>" aria-label="Написать в Telegram"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path fill="#FFFFFF" d="M21.4 4.3 2.9 11.4c-.9.4-.9 1.4 0 1.7l4.6 1.4 1.8 5.5c.2.7 1.1.9 1.6.4l2.6-2.4 4.7 3.5c.6.4 1.4.1 1.6-.6l3.1-14.7c.2-.8-.6-1.4-1.5-.9zM9.9 14.7l-.4 3.5-1.4-4.5 9.5-6-7.7 7z"/></svg></a>
      <button class="btn-call" type="button" data-open="call-modal">Заказать звонок</button>
    </div>
  </div>
</nav>
<!-- КОНЕЦ: мобильное меню. -->

