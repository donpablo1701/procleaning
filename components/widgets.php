<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!-- Всплывающее уведомление для ещё не созданных страниц. -->
<div class="toast" id="toast" role="status" hidden></div>

<!-- Floating contact button: below 1280px -->
<!-- НАЧАЛО: плавающая кнопка связи на экранах уже 1280 px. -->
<div class="fab" id="fab">
  <ul class="fab-list" id="fab-list" hidden>
    <li><button class="fab-req" type="button" data-open="call-modal" data-title="Оставить заявку" data-service="Плавающая кнопка: оставить заявку"><span class="lbl">Оставить заявку</span><span class="soc req"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></span></button></li>
    <li><a href="<?= $contacts['telegram'] ?>"><span class="lbl">Telegram</span><span class="soc tg"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24"><path fill="#FFFFFF" d="M21.4 4.3 2.9 11.4c-.9.4-.9 1.4 0 1.7l4.6 1.4 1.8 5.5c.2.7 1.1.9 1.6.4l2.6-2.4 4.7 3.5c.6.4 1.4.1 1.6-.6l3.1-14.7c.2-.8-.6-1.4-1.5-.9zM9.9 14.7l-.4 3.5-1.4-4.5 9.5-6-7.7 7z"/></svg></span></a></li>
    <li><a href="<?= $contacts['viber'] ?>"><span class="lbl">Viber</span><span class="soc viber"><svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8c-5 0-8.6 2.6-8.6 8.1 0 2.9 1 4.9 2.6 6.1v3.6l3.1-2.4c.9.2 1.9.3 2.9.3 5 0 8.6-2.6 8.6-7.6S17 2.8 12 2.8z"/><path d="M9.3 7.8c.4-.4 1-.4 1.3.1l.6 1c.2.4.1.8-.2 1.1l-.4.3c.4 1 1.2 1.8 2.2 2.2l.3-.4c.3-.3.7-.4 1.1-.2l1 .6c.5.3.5.9.1 1.3l-.5.5c-.6.6-1.6.7-2.4.3-1.6-.8-2.9-2.1-3.7-3.7-.4-.8-.3-1.8.3-2.4z" fill="#FFFFFF" stroke="none"/></svg></span></a></li>
    <li><a href="<?= $contacts['tel'] ?>"><span class="lbl">Позвонить</span><span class="soc call"><svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></span></a></li>
  </ul>
  <button class="fab-main" id="fab-main" type="button" aria-label="Связаться с мастером" aria-expanded="false" aria-controls="fab-list">
    <svg class="i-chat" aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01" stroke-width="3"/></svg>
    <svg class="i-close" aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
  </button>
</div>
<!-- КОНЕЦ: плавающая кнопка. -->

<!-- Кнопка возврата наверх: только для компьютеров и планшетов с мышью. -->
<button class="back-top" id="back-top" type="button" aria-label="Вернуться наверх" title="Наверх" tabindex="-1"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>

