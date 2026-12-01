<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
require_once __DIR__ . '/../data/works.php';
$esc = static function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
?>
<main id="top" class="works-page">
  <!-- Компактный первый экран: фотографии остаются главным содержанием. -->
  <section class="works-intro"><div class="wrap">
    <nav class="works-crumb" aria-label="Хлебные крошки"><a href="/">Главная</a> / Примеры работ</nav>
    <p class="eyebrow">Результаты уборки</p>
    <h1>Примеры уборки и химчистки <span class="script"><span class="brush">в Слуцке</span></span></h1>
    <p>Посмотрите, как меняются помещения и мебель после профессиональной уборки. Нажмите на фотографию, чтобы рассмотреть её крупнее.</p>
  </div></section>
  <!-- Фотографии выводятся в порядке массива data/works.php, без видимых подписей.
       Для добавления ряда скопируйте блок из четырёх записей в data/works.php.
       Сетка и кольцевая галерея автоматически учитывают все новые фотографии. -->
  <section class="works-gallery-section" aria-label="Фотографии работ"><div class="wrap">
    <h2 class="works-heading-right">Фотографии <span class="script">до и после</span></h2>
    <div class="works-grid" id="works-grid">
      <?php if ($works): ?>
      <?php foreach ($works as $work): ?>
      <a class="works-tile" href="<?= $esc($work['src']) ?>"><img src="<?= $esc($work['thumb'] ?? $work['src']) ?>" alt="<?= $esc($work['alt'] ?? '') ?>" loading="lazy" decoding="async" width="640" height="480"><span class="works-zoom" aria-hidden="true">+</span></a>
      <?php endforeach; ?>
      <?php else: ?>
      <!-- Кликабельные тестовые изображения, автоматически исчезают после добавления реальных фото. -->
      <?php for ($n=1;$n<=24;$n++): 
        $demo = 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="960" height="720" viewBox="0 0 960 720"><rect width="960" height="720" fill="#EEF6F0"/><g fill="#2F6B47" font-family="sans-serif" text-anchor="middle"><text x="480" y="350" font-size="54">Фото '.$n.'</text><text x="480" y="410" font-size="24">Тестовая заглушка</text></g></svg>');
      ?>
      <a class="works-tile" href="<?= $esc($demo) ?>"><img src="<?= $esc($demo) ?>" alt="Тестовая заглушка <?= $n ?>" width="640" height="480" loading="lazy"><span class="works-zoom" aria-hidden="true">+</span></a>
      <?php endfor; ?>
      <?php endif; ?>
    </div>
    <?php if (!$works): ?><p class="works-demo-note">Фотографии работ скоро появятся здесь.</p><?php endif; ?>
  </div></section>

  <!-- Призыв прислать фотографии для предварительной оценки. -->
  <section class="works-contact"><div class="wrap works-contact-row"><div><h2>Хотите обсудить <span class="script">вашу уборку?</span></h2><p>Пришлите фотографии помещения или мебели. Обсудим объём работ и стоимость без обязательств.</p></div><div class="about-cta"><button class="btn-order" type="button" data-open="photo-modal">Узнать стоимость по фото</button></div></div></section>
  <!-- SEO-текст без неподтверждённых утверждений о конкретных фотографиях. -->
  <section class="works-seo"><div class="wrap">
    <h2 class="works-heading-right">Чистота, которую <span class="script">видно</span></h2>
    <div class="works-copy">
      <p>Выполняю генеральную и поддерживающую уборку, уборку после ремонта и переезда. Особое внимание уделяю кухне, санузлу, труднодоступным местам и поверхностям, на которых скапливаются пыль, жир и известковый налёт. Состав работ согласуем заранее, исходя из состояния помещения и ваших пожеланий.</p>
      <p>Чищу диваны и ковры непосредственно у клиента, подбирая средства с учётом материала и характера загрязнений. Также выполняю мойку окон. Возможность удаления сложных пятен зависит от их давности и состояния поверхности, поэтому результат оцениваю индивидуально.</p>
      <p>Работаю лично, привожу профессиональную технику и необходимые средства. Согласованная стоимость не меняется из-за сложности оговорённой работы. Вы проверяете результат до оплаты. Консультация и выезд для оценки в Слуцке бесплатны.</p><a class="btn-more" href="/o-mastere/">Подробнее о мастере</a>
    </div>
  </div></section>
  <!-- Нативное модальное окно: без внешних библиотек, с клавиатурой и свайпами. -->
  <dialog class="works-lightbox" id="works-lightbox" aria-label="Просмотр фотографий">
    <button class="works-close" type="button" aria-label="Закрыть">×</button>
    <button class="works-prev" type="button" aria-label="Предыдущая фотография">‹</button>
    <img class="works-full" alt="">
    <button class="works-next" type="button" aria-label="Следующая фотография">›</button>
    <div class="works-count" aria-live="polite"></div>
  </dialog>
</main>
