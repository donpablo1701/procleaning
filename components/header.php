<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!-- Ссылки на разделы главной учитывают текущую страницу. -->
<!-- НАЧАЛО: шапка — логотип, навигация, контакты и кнопка звонка. -->
<header class="header">
  <div class="wrap">
    <a class="logo" href="<?= !empty($isHome) ? '' : '/' ?>#top" aria-label="ProCleaning — на главную">
      <svg aria-hidden="true" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11 L12 4 L21 11"/><path d="M5 10 V20 H19 V10"/><path d="M12 18 C 9 15, 10 12, 14 11 C 15 14, 14 17, 12 18 Z"/></svg>
      <span><b>ProCleaning</b><small>уборка в Слуцке</small></span>
    </a>

    <ul class="nav" aria-label="Основное меню">
      <li class="has-sub">
        <!-- Выпадающий список услуг: ссылки на якоря карточек. -->
        <div class="nav-parent"><a class="nav-link" href="/uslugi/"><span>Услуги</span></a><button class="nav-toggle" type="button" aria-label="Раскрыть: Услуги" aria-expanded="false" aria-controls="dd-services"><svg class="chev" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button></div>
        <div class="dropdown wide" id="dd-services">
          <div>
            <div class="group">По видам уборки</div>
            <ul>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#generalnaya-uborka"><span>Генеральная уборка</span></a></li>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#podderzhivayushchaya-uborka"><span>Поддерживающая уборка</span></a></li>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uborka-posle-remonta"><span>Уборка после ремонта</span></a></li>
              <li><a href="/uborka-posle-pereezda" data-page><span>Уборка после переезда</span></a></li>
              <li><a href="/uborka-posle-pereezda" data-page><span>Уборка после квартирантов</span></a></li>
            </ul>
          </div>
          <div>
            <div class="group">По объектам уборки</div>
            <ul>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uslugi"><span>Уборка квартир</span></a></li>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uborka-domov"><span>Уборка домов и коттеджей</span></a></li>
              <li><a href="/uborka-kuhni" data-page><span>Уборка кухни</span></a></li>
              <li><a href="/uborka-sanuzla" data-page><span>Уборка санузла</span></a></li>
              <li><a href="/uborka-ofisov" data-page><span>Уборка офисов</span></a></li>
              <li><a href="/uborka-ofisov" data-page><span>Уборка магазинов</span></a></li>
            </ul>
          </div>
          <div>
            <div class="group">Мойка и стирка</div>
            <ul>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon"><span>Мойка окон</span></a></li>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon"><span>Мойка балконов и лоджий</span></a></li>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon"><span>Мойка витрин</span></a></li>
              <li><a href="/shtory" data-page><span>Стирка штор и тюля</span></a></li>
            </ul>
          </div>
          <div>
            <div class="group">Химчистка</div>
            <ul>
              <li><a href="/himchistka" data-page><span>Химчистка мягкой мебели</span></a></li>
              <li><a href="<?= !empty($isHome) ? '' : '/' ?>#himchistka"><span>Химчистка диванов</span></a></li>
              <li><a href="/himchistka" data-page><span>Химчистка кресел и стульев</span></a></li>
              <li><a href="/himchistka" data-page><span>Химчистка матрасов</span></a></li>
              <li><a href="/himchistka" data-page><span>Химчистка ковров</span></a></li>
              <li><a href="/himchistka" data-page><span>Химчистка ковролина</span></a></li>
            </ul>
          </div>
        </div>
      </li>
      <li><a class="nav-link" href="<?= !empty($isHome) ? '' : '/' ?>#table-open"><span>Цены</span></a></li>
      <li><a class="nav-link" href="/kalkulyator" data-page><span>Калькулятор</span></a></li>
      <li class="has-sub">
        <div class="nav-parent"><a class="nav-link" href="/o-mastere/"><span>О мастере</span></a><button class="nav-toggle" type="button" aria-label="Раскрыть: О мастере" aria-expanded="false" aria-controls="dd-about"><svg class="chev" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button></div>
        <div class="dropdown" id="dd-about"><ul>
          <li><a href="/o-mastere/"><span>О мастере</span></a></li>
          <li><a href="/primery-rabot/"><span>Примеры работ</span></a></li>
          <li><a href="/otzyvy/"><span>Отзывы клиентов</span></a></li>
        </ul></div>
      </li>
      <li class="has-sub">
        <div class="nav-parent"><a class="nav-link" href="/blog/"><span>Полезное</span></a><button class="nav-toggle" type="button" aria-label="Раскрыть: Полезное" aria-expanded="false" aria-controls="dd-blog"><svg class="chev" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2F6B47" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg></button></div>
        <div class="dropdown" id="dd-blog"><ul>
          <li><a href="/blog/"><span>Блог</span></a></li>
          <li><a href="/voprosy-i-otvety/"><span>Вопросы и ответы</span></a></li>
          <li><a href="/uborka-territorii/" data-page><span>Уборка территории</span></a></li>
          <li><a href="/pokos-travy/" data-page><span>Покос травы</span></a></li>
        </ul></div>
      </li>
      <li><a class="nav-link" href="<?= !empty($isHome) ? '' : '/' ?>#kontakty"><span>Контакты</span></a></li>
    </ul>

    <div class="contacts">
      <div class="socials">
        <a class="soc viber" href="<?= $contacts['viber'] ?>" aria-label="Написать в Viber">
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8c-5 0-8.6 2.6-8.6 8.1 0 2.9 1 4.9 2.6 6.1v3.6l3.1-2.4c.9.2 1.9.3 2.9.3 5 0 8.6-2.6 8.6-7.6S17 2.8 12 2.8z"/><path d="M9.3 7.8c.4-.4 1-.4 1.3.1l.6 1c.2.4.1.8-.2 1.1l-.4.3c.4 1 1.2 1.8 2.2 2.2l.3-.4c.3-.3.7-.4 1.1-.2l1 .6c.5.3.5.9.1 1.3l-.5.5c-.6.6-1.6.7-2.4.3-1.6-.8-2.9-2.1-3.7-3.7-.4-.8-.3-1.8.3-2.4z" fill="#FFFFFF" stroke="none"/></svg>
        </a>
        <a class="soc tg" href="<?= $contacts['telegram'] ?>" aria-label="Написать в Telegram">
          <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path fill="#FFFFFF" d="M21.4 4.3 2.9 11.4c-.9.4-.9 1.4 0 1.7l4.6 1.4 1.8 5.5c.2.7 1.1.9 1.6.4l2.6-2.4 4.7 3.5c.6.4 1.4.1 1.6-.6l3.1-14.7c.2-.8-.6-1.4-1.5-.9zM9.9 14.7l-.4 3.5-1.4-4.5 9.5-6-7.7 7z"/></svg>
        </a>
      </div>
      <div class="phone-block">
        <a href="<?= $contacts['tel'] ?>"><?= $contacts['display'] ?></a>
        <span>Ежедневно · время по договорённости</span>
      </div>
      <button class="btn-call" type="button" data-open="call-modal">Заказать звонок</button>
    </div>

    <button class="burger" id="burger" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="m-panel">
      <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h10"/></svg>
    </button>
  </div>
</header>
<!-- КОНЕЦ: шапка. -->

