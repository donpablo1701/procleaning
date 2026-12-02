<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!-- Callback modal -->
<!-- НАЧАЛО: окно заказа звонка; data-open=call-modal открывает его. -->
<div class="overlay" id="call-modal" hidden>
  <div class="modal small" role="dialog" aria-modal="true" aria-labelledby="call-title">
    <div class="modal-head">
      <div>
        <h2 id="call-title">Заказать звонок</h2>
        <p class="sub">Оставьте номер — перезвоню и отвечу на вопросы.</p>
      </div>
      <button class="x" type="button" data-close aria-label="Закрыть"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
    <!-- Поля формы звонка; service_source хранит источник заявки. -->
    <form class="form" action="/send.php" method="post" enctype="multipart/form-data" novalidate>
<input type="hidden" name="form_type" value="callback">
      <?php require __DIR__ . '/form-context.php'; ?>
      <input type="hidden" name="service_source" id="c-source" value="">

      <div class="field">
        <label for="c-name">Как к вам обращаться</label>
        <input type="text" id="c-name" name="name" autocomplete="given-name" placeholder="Имя" data-autofocus>
      </div>
      <div class="field">
        <label for="c-phone">Телефон *</label>
        <input type="tel" id="c-phone" name="phone" autocomplete="tel" inputmode="tel" placeholder="+375 (__) ___-__-__" data-phone>
      </div>
      <div class="field">
        <span class="lab">Фото (необязательно)</span>
        <label class="upload" for="c-photos">
          <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h3l2-3h6l2 3h3v12H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
          <span class="upload-text">Прикрепить фото</span>
          <input type="file" id="c-photos" name="photos[]" accept="image/*" multiple>
        </label>
        <div class="thumbs"></div>
      </div>
      <label class="consent" for="c-consent">
        <input type="checkbox" id="c-consent" name="consent" data-consent checked>
        <span>Согласен на обработку персональных данных</span>
      </label>
      <div class="err" hidden></div>
      <button class="btn btn-main" type="submit">Жду звонка</button>
    </form>
    <!-- Сообщение об успешной проверке формы; реальной отправки пока нет. -->
    <div class="done" hidden>
      <div class="big">Спасибо!</div>
      <p>Перезвоню в удобное для вас время.</p>
      <p class="hint">Прототип: на рабочем сайте здесь подключится отправка заявки.</p>
    </div>
  </div>
</div>
<!-- КОНЕЦ: окно заказа звонка. -->

<!-- Photo request modal -->
<!-- НАЧАЛО: окно оценки стоимости по фото; data-open=photo-modal открывает его. -->
<div class="overlay" id="photo-modal" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="form-title">
    <div class="modal-head">
      <div>
        <h2 id="form-title">Узнать цену уборки</h2>
        <p class="sub">Пришлите фото — посмотрю и перезвоню с ценой.</p>
      </div>
      <button class="x" type="button" data-close aria-label="Закрыть"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    </div>
    <!-- Поля формы оценки стоимости. -->
    <form class="form" action="/send.php" method="post" enctype="multipart/form-data" novalidate>
<input type="hidden" name="form_type" value="photo">
      <?php require __DIR__ . '/form-context.php'; ?>
      <input type="hidden" name="service_source" value="">
      <div class="field">
        <label for="f-name">Как к вам обращаться</label>
        <input type="text" id="f-name" name="name" autocomplete="given-name" placeholder="Имя" data-autofocus>
      </div>
      <div class="field">
        <label for="f-phone">Телефон *</label>
        <input type="tel" id="f-phone" name="phone" autocomplete="tel" inputmode="tel" placeholder="+375 (__) ___-__-__" data-phone>
      </div>
      <div class="field">
        <!-- Единый раскрывающийся список услуг с вложенными категориями. -->
        <label id="f-service-label" for="f-service-trigger">Что нужно сделать</label>
        <div class="service-picker" data-service-picker>
          <input type="hidden" id="f-service" name="service" value="">
          <button type="button" class="service-trigger" id="f-service-trigger" aria-expanded="false" aria-controls="f-service-menu"><span>Выберите услугу</span><span aria-hidden="true">⌄</span></button>
          <div class="service-menu" id="f-service-menu" hidden>
            <details class="service-group">
              <summary>По видам уборки</summary>
              <button type="button" data-service-option>Генеральная уборка</button>
              <button type="button" data-service-option>Поддерживающая уборка</button>
              <button type="button" data-service-option>Уборка после ремонта</button>
              <button type="button" data-service-option>Уборка после переезда</button>
              <button type="button" data-service-option>Уборка после квартирантов</button>
            </details>
            <details class="service-group">
              <summary>По объектам уборки</summary>
              <button type="button" data-service-option>Уборка квартир</button>
              <button type="button" data-service-option>Уборка домов и коттеджей</button>
              <button type="button" data-service-option>Уборка кухни</button>
              <button type="button" data-service-option>Уборка санузла</button>
              <button type="button" data-service-option>Уборка офисов</button>
              <button type="button" data-service-option>Уборка магазинов</button>
            </details>
            <details class="service-group">
              <summary>Мойка и стирка</summary>
              <button type="button" data-service-option>Мойка окон</button>
              <button type="button" data-service-option>Мойка балконов и лоджий</button>
              <button type="button" data-service-option>Мойка витрин</button>
              <button type="button" data-service-option>Стирка штор и тюля</button>
            </details>
            <details class="service-group">
              <summary>Химчистка</summary>
              <button type="button" data-service-option>Химчистка мягкой мебели</button>
              <button type="button" data-service-option>Химчистка диванов</button>
              <button type="button" data-service-option>Химчистка кресел и стульев</button>
              <button type="button" data-service-option>Химчистка матрасов</button>
              <button type="button" data-service-option>Химчистка ковров</button>
              <button type="button" data-service-option>Химчистка ковролина</button>
            </details>
            <button type="button" data-service-option>Другое / Нужна консультация</button>
          </div>
        </div>
      </div>
      <!-- Загрузка фото и область предпросмотра. -->
      <div class="field">
        <span class="lab">Фото (необязательно)</span>
        <label class="upload" for="f-photos">
          <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h3l2-3h6l2 3h3v12H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
          <span class="upload-text">Прикрепить фото</span>
          <input type="file" id="f-photos" name="photos[]" accept="image/*" multiple>
        </label>
        <div class="thumbs"></div>
        <div class="hint">До 5 фото. По ним проще сразу назвать точную цену.</div>
      </div>
      <div class="field">
        <label for="f-comment">Комментарий</label>
        <textarea id="f-comment" name="comment" placeholder="Площадь, адрес, удобное время"></textarea>
      </div>
      <label class="consent" for="f-consent">
        <input type="checkbox" id="f-consent" name="consent" data-consent checked>
        <span>Согласен на обработку персональных данных</span>
      </label>
      <div class="err" hidden></div>
      <button class="btn btn-main" type="submit">Отправить</button>
    </form>
    <!-- Сообщение после проверки формы; реальной отправки пока нет. -->
    <div class="done" hidden>
      <div class="big">Спасибо!</div>
      <p>Заявка принята. Перезвоню в ближайшее время.</p>
      <p class="hint">Прототип: на рабочем сайте здесь подключится отправка заявки.</p>
    </div>
  </div>
</div>
<!-- КОНЕЦ: окно оценки стоимости. -->

