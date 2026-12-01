<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!-- Ссылки на разделы главной учитывают текущую страницу. -->
<!-- НАЧАЛО: подвал — контакты, ссылки на услуги и разделы. -->
<footer class="footer" id="kontakty">
  <div class="wrap">
    <div class="f-grid">
      <!-- Контакты мастера: при замене телефона обновите текст, tel и ссылки мессенджеров во всех блоках. -->
      <div class="f-brand">
        <a class="logo f-logo" href="<?= !empty($isHome) ? '' : '/' ?>#top">
          <svg aria-hidden="true" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11 L12 4 L21 11"/><path d="M5 10 V20 H19 V10"/><path d="M12 18 C 9 15, 10 12, 14 11 C 15 14, 14 17, 12 18 Z"/></svg>
          <span><b>ProCleaning</b><small>уборка в Слуцке</small></span>
        </a>
        <p>Частный мастер по уборке квартир и домов. Цена до начала работы, оплата после приёмки.</p>
        <a class="f-phone" href="<?= $contacts['tel'] ?>"><?= $contacts['display'] ?></a>
        <span class="f-hours">Ежедневно · время по договорённости</span>
        <div class="f-soc">
          <a class="soc viber" href="<?= $contacts['viber'] ?>" aria-label="Написать в Viber"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8c-5 0-8.6 2.6-8.6 8.1 0 2.9 1 4.9 2.6 6.1v3.6l3.1-2.4c.9.2 1.9.3 2.9.3 5 0 8.6-2.6 8.6-7.6S17 2.8 12 2.8z"/><path d="M9.3 7.8c.4-.4 1-.4 1.3.1l.6 1c.2.4.1.8-.2 1.1l-.4.3c.4 1 1.2 1.8 2.2 2.2l.3-.4c.3-.3.7-.4 1.1-.2l1 .6c.5.3.5.9.1 1.3l-.5.5c-.6.6-1.6.7-2.4.3-1.6-.8-2.9-2.1-3.7-3.7-.4-.8-.3-1.8.3-2.4z" fill="#FFFFFF" stroke="none"/></svg></a>
          <a class="soc tg" href="<?= $contacts['telegram'] ?>" aria-label="Написать в Telegram"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path fill="#FFFFFF" d="M21.4 4.3 2.9 11.4c-.9.4-.9 1.4 0 1.7l4.6 1.4 1.8 5.5c.2.7 1.1.9 1.6.4l2.6-2.4 4.7 3.5c.6.4 1.4.1 1.6-.6l3.1-14.7c.2-.8-.6-1.4-1.5-.9zM9.9 14.7l-.4 3.5-1.4-4.5 9.5-6-7.7 7z"/></svg></a>
          <button class="f-call" type="button" data-open="call-modal" data-service="Подвал: заказать звонок">Заказать звонок</button>
        </div>
      </div>

      <!-- Категории услуг повторяют верхнее меню; ссылки временно ведут к существующим блокам. -->
      <nav class="f-col" aria-label="По видам уборки">
        <h3>По видам уборки</h3>
        <ul>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#generalnaya-uborka">Генеральная уборка</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#podderzhivayushchaya-uborka">Поддерживающая уборка</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uborka-posle-remonta">Уборка после ремонта</a></li>
          <li><a href="/uborka-posle-pereezda" data-page>Уборка после переезда</a></li>
          <li><a href="/uborka-posle-pereezda" data-page>Уборка после квартирантов</a></li>
        </ul>
      </nav>

      <nav class="f-col" aria-label="По объектам уборки">
        <h3>По объектам уборки</h3>
        <ul>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uslugi">Уборка квартир</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#uborka-domov">Уборка домов и коттеджей</a></li>
          <li><a href="/uborka-kuhni" data-page>Уборка кухни</a></li>
          <li><a href="/uborka-sanuzla" data-page>Уборка санузла</a></li>
          <li><a href="/uborka-ofisov" data-page>Уборка офисов</a></li>
          <li><a href="/uborka-ofisov" data-page>Уборка магазинов</a></li>
        </ul>
      </nav>

      <nav class="f-col" aria-label="Мойка и стирка">
        <h3>Мойка и стирка</h3>
        <ul>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon">Мойка окон</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon">Мойка балконов и лоджий</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#mojka-okon">Мойка витрин</a></li>
          <li><a href="/shtory" data-page>Стирка штор и тюля</a></li>
        </ul>
      </nav>

      <nav class="f-col" aria-label="Химчистка">
        <h3>Химчистка</h3>
        <ul>
          <li><a href="/himchistka" data-page>Химчистка мягкой мебели</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#himchistka">Химчистка диванов</a></li>
          <li><a href="/himchistka" data-page>Химчистка кресел и стульев</a></li>
          <li><a href="/himchistka" data-page>Химчистка матрасов</a></li>
          <li><a href="/himchistka" data-page>Химчистка ковров</a></li>
          <li><a href="/himchistka" data-page>Химчистка ковролина</a></li>
        </ul>
      </nav>

      <nav class="f-col" aria-label="Информация">
        <h3>Информация</h3>
        <ul>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#top">Главная</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#table-open">Цены</a></li>
          <li><a href="/kalkulyator" data-page>Калькулятор</a></li>
          <li><a href="/primery-rabot/">Примеры работ</a></li>
          <li><a href="/otzyvy/">Отзывы клиентов</a></li>
          <li><a href="/uslugi/">Все услуги</a></li>
          <li><a href="/o-mastere/">О мастере</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#voprosy">Вопросы и ответы</a></li>
          <li><a href="/blog" data-page>Блог</a></li>
          <li><a href="<?= !empty($isHome) ? '' : '/' ?>#kontakty">Контакты</a></li>
        </ul>
      </nav>
    </div>

    <div class="f-bottom">
      <span>© 2026 ProCleaning · Слуцк и Слуцкий район</span>
      <span>Самозанятый [ФИО полностью] · УНП [номер]</span>
      <a href="#policy" id="policy">Политика обработки персональных данных</a>
      <!-- Подпись разработчика: ссылку добавим после согласования адреса. -->
      <!-- Ссылка на разработчика и специалиста по продвижению. -->
      <span class="f-credit"><a href="https://t.me/pavelbel01" target="_blank" rel="noopener noreferrer">Разработка и продвижение сайта</a></span>
    </div>
  </div>
</footer>
<!-- КОНЕЦ: подвал. -->

