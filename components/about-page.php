<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?>
<main id="top" class="master-page">
  <!-- Первый экран: знакомство и основные условия работы. -->
  <section class="mp-section mp-hero">
    <div class="wrap">
      <nav class="mp-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / О мастере</nav>
      <div class="mp-split">
        <div>
          <p class="eyebrow">Давайте познакомимся</p>
          <h1>Частный мастер по уборке <span class="script"><span class="brush">в Слуцке</span></span></h1>
          <p class="mp-lead">Меня зовут Вячеслав. Я лично убираю квартиры и частные дома уже более двух лет. Работаю один, без посредников и сменных бригад.</p>
          <p>Мне важно, чтобы вы могли спокойно доверить мне свой дом и остались довольны результатом.</p>
          <div class="about-cta"><button class="btn-order" type="button" data-open="call-modal" data-service="О мастере: знакомство">Познакомиться и обсудить уборку</button><a class="btn-more" href="<?= $contacts['tel'] ?>">Позвонить</a></div>
        </div>
        <div class="mp-photo"><img src="/img/master-976.webp" srcset="/img/master-600.webp 600w, /img/master-976.webp 976w" sizes="(min-width:860px) 460px, 90vw" width="976" height="1088" alt="Мастер за уборкой с профессиональными средствами">
<!-- Демонстрационные оценки: заменить подтверждёнными данными перед публикацией. Ссылки пока не заданы. -->
          <div class="mp-ratings" aria-label="Пример оформления рейтингов">
            <div class="mp-rating"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#4285F4" d="M43.6 24.5c0-1.4-.1-2.8-.4-4.1H24v7.8h11a9.4 9.4 0 0 1-4.1 6.2v5.1h6.6c3.9-3.6 6.1-8.8 6.1-15z"/><path fill="#34A853" d="M24 44c5.5 0 10.1-1.8 13.5-4.5l-6.6-5.1c-1.8 1.2-4.1 1.9-6.9 1.9-5.3 0-9.8-3.6-11.4-8.4H5.8v5.3A20 20 0 0 0 24 44z"/><path fill="#FBBC05" d="M12.6 27.9a12 12 0 0 1 0-7.8v-5.3H5.8a20 20 0 0 0 0 18.4z"/><path fill="#EA4335" d="M24 11.7c3 0 5.7 1 7.8 3.1l5.8-5.8A19.2 19.2 0 0 0 24 4 20 20 0 0 0 5.8 14.8l6.8 5.3C14.2 15.3 18.7 11.7 24 11.7z"/></svg><div><strong>Google <span class="mp-score"><span aria-hidden="true">★</span> 5,0</span></strong><small>На основании 17 отзывов</small></div></div>
            <div class="mp-rating"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="23" fill="#FC3F1D"/><path fill="#fff" d="M27 12h-4c-6 0-9 3-9 8 0 4 2 6 6 9l-7 10h6l7-11-3-2c-3-2-4-3-4-6 0-2 2-4 5-4h3v23h5V12z"/></svg><div><strong>Яндекс <span class="mp-score"><span aria-hidden="true">★</span> 5,0</span></strong><small>На основании 31 отзыва</small></div></div>
            <small class="mp-rating-demo">Пример оформления рейтингов</small>
          </div>
        </div>
      </div>
      <div class="mp-facts"><div><strong>2+ года</strong>опыта в клининге</div><div><strong>50%</strong>клиентов по рекомендациям</div><div><strong>0 руб.</strong>консультация и выезд для оценки</div><div><strong>После уборки</strong>оплата после проверки</div></div>
    </div>
  </section>
  <!-- Преимущества: ответы на основные возражения клиентов. -->
  <section class="mp-section"><div class="wrap">
    <p class="eyebrow">Мои принципы</p><h2>Убираю так, как убирал бы <span class="script"><span class="brush">у себя дома</span></span></h2>
    <div class="mp-grid">
      <article><span>01</span><h3>Не для галочки</h3><p>Внимательно отношусь к деталям и заранее уточняю, какие места для вас особенно важны. Если взялся за работу, делаю её как следует.</p></article>
      <article><span>02</span><h3>Цена не меняется в процессе</h3><p>Объём и стоимость согласуем до начала. Если согласованная работа оказалась сложнее, чем я предполагал, не перекладываю эту ошибку на вас.</p></article>
      <article><span>03</span><h3>Оплата после проверки</h3><p>Сначала вы принимаете результат уборки. Если есть замечания к согласованной работе, обсуждаем и устраняем их до оплаты.</p></article>
      <article><span>04</span><h3>Личная ответственность</h3><p>Несу полную материальную ответственность за ущерб имуществу, причинённый по моей вине во время уборки.</p></article>
      <article><span>05</span><h3>Всегда один мастер</h3><p>Вы заранее знаете, кто придёт к вам домой. При повторном заказе не нужно заново объяснять свои пожелания другому исполнителю.</p></article>
      <article><span>06</span><h3>Всё необходимое привожу сам</h3><p>Профессиональная техника, чистящие средства и расходные материалы включены в согласованную стоимость.</p></article>
    </div>
  </div></section>
  <!-- Доверие: возможность познакомиться до заказа. -->
  <section class="mp-section mp-tint"><div class="wrap mp-split">
    <div><p class="eyebrow">Без обязательств</p><h2>Не обязательно заказывать уборку сразу</h2><p class="mp-lead">Понимаю, что впустить незнакомого человека в свой дом — непростое решение.</p><p>Можем сначала поговорить по телефону или встретиться, обсудить ваши пожелания и оценить объём работ. Консультация и выезд для оценки в Слуцке бесплатны.</p><button class="btn-order" type="button" data-open="call-modal" data-service="О мастере: бесплатная консультация">Договориться о встрече</button></div>
    <div class="mp-note"><blockquote class="quote">«Если взялся — нужно делать как следует»</blockquote><p>Для меня важнее, чтобы вы захотели обратиться снова и могли спокойно рекомендовать меня знакомым.</p></div>
  </div></section>
  <!-- Оборудование и бережное отношение к поверхностям. -->
  <section class="mp-section"><div class="wrap"><p class="eyebrow">Профессиональный подход</p><h2>Чистота без лишних забот</h2><div class="mp-grid mp-three"><article><h3>Своя техника</h3><p>Использую профессиональное оборудование для уборки и химчистки на дому.</p></article><article><h3>Подходящие средства</h3><p>Подбираю химию с учётом материала поверхности и характера загрязнений.</p></article><article><h3>Ваши пожелания</h3><p>Заранее обсуждаем деликатные поверхности, ограничения и особенности вашего дома.</p></article></div></div></section>
  <!-- Портфолио и отзывы: только реальные материалы, без вымышленных оценок. -->
  <section class="mp-section mp-tint"><div class="wrap"><p class="eyebrow">Результаты и рекомендации</p><h2>Лучше один раз увидеть</h2><p>Посмотрите примеры уборки и химчистки. Каждый второй клиент обращается ко мне по рекомендации.</p><div class="about-cta"><a class="btn-more" href="/#raboty">Посмотреть примеры работ</a></div></div></section>
  <!-- Этапы заказа. -->
  <section class="mp-section"><div class="wrap"><p class="eyebrow">Как всё происходит</p><h2>От знакомства до чистого дома</h2><div class="mp-grid mp-four"><article><span>1</span><h3>Обсуждаем</h3><p>Расскажите, что нужно убрать.</p></article><article><span>2</span><h3>Согласуем</h3><p>Уточняем объём, дату и цену.</p></article><article><span>3</span><h3>Убираю</h3><p>Привожу всё необходимое и выполняю работу.</p></article><article><span>4</span><h3>Принимаете</h3><p>Проверяете результат и оплачиваете.</p></article></div></div></section>
  <!-- Вопросы о доверии и условиях работы. -->
  <section class="mp-section mp-tint"><div class="wrap"><h2>Что ещё важно знать</h2><div class="mp-faq">
    <details class="faq-item"><summary><span class="q-num">1</span><span class="q-text">Можно ли присутствовать во время уборки?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Да, можем заранее обсудить удобный для вас порядок работы.</p></div></details>
    <details class="faq-item"><summary><span class="q-num">2</span><span class="q-text">Что если результат меня не устроит?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>При приёмке обсудим замечания к согласованному объёму и исправим недочёты до оплаты.</p></div></details>
    <details class="faq-item"><summary><span class="q-num">3</span><span class="q-text">Что если во время уборки что-то повредится?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Если ущерб причинён по моей вине, беру на себя материальную ответственность и компенсирую его.</p></div></details>
    <details class="faq-item"><summary><span class="q-num">4</span><span class="q-text">Нужно ли покупать бытовую химию?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Нет, необходимые средства и оборудование привожу с собой.</p></div></details>
    <details class="faq-item"><summary><span class="q-num">5</span><span class="q-text">Можно ли узнать стоимость заранее?</span><span class="q-ic" aria-hidden="true"></span></summary><div class="faq-a"><p>Да. Консультация и выезд для оценки бесплатны. До начала работы согласуем цену.</p></div></details>
  </div></div></section>
  <!-- Финальный призыв к контакту. -->
  <section class="mp-section"><div class="wrap mp-final"><h2>Давайте обсудим уборку вашего дома</h2><p>Расскажите, какая помощь вам нужна. Проконсультирую и помогу определиться с объёмом работ.</p><div class="about-cta"><button class="btn-order" type="button" data-open="call-modal" data-service="О мастере: финальный блок">Заказать звонок</button><a class="btn-more" href="<?= $contacts['tel'] ?>"><?= $contacts['display'] ?></a></div></div></section>
</main>
