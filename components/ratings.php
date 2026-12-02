<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } 
// Данные берём из одного справочника; оформление остаётся прежним.
require __DIR__.'/../data/ratings.php';
$reviewLabel = static function (int $count): string {
    $last = $count % 10;
    $lastTwo = $count % 100;
    return $count . ' ' . (($lastTwo >= 11 && $lastTwo <= 14) ? 'отзывов' : ($last === 1 ? 'отзыва' : 'отзывов'));
};
// После «на основании» используется родительный падеж.
?>
<!-- Демонстрационные оценки: заменить подтверждёнными данными перед публикацией. Ссылки пока не заданы. -->
          <div class="mp-ratings" aria-label="Рейтинги на площадках">
            <div class="mp-rating"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#4285F4" d="M43.6 24.5c0-1.4-.1-2.8-.4-4.1H24v7.8h11a9.4 9.4 0 0 1-4.1 6.2v5.1h6.6c3.9-3.6 6.1-8.8 6.1-15z"/><path fill="#34A853" d="M24 44c5.5 0 10.1-1.8 13.5-4.5l-6.6-5.1c-1.8 1.2-4.1 1.9-6.9 1.9-5.3 0-9.8-3.6-11.4-8.4H5.8v5.3A20 20 0 0 0 24 44z"/><path fill="#FBBC05" d="M12.6 27.9a12 12 0 0 1 0-7.8v-5.3H5.8a20 20 0 0 0 0 18.4z"/><path fill="#EA4335" d="M24 11.7c3 0 5.7 1 7.8 3.1l5.8-5.8A19.2 19.2 0 0 0 24 4 20 20 0 0 0 5.8 14.8l6.8 5.3C14.2 15.3 18.7 11.7 24 11.7z"/></svg><div><strong>Google <span class="mp-score"><span aria-hidden="true">★</span> <?= number_format($ratings['google']['score'], 1, ',', '') ?></span></strong><small>На основании <?= $reviewLabel($ratings['google']['count']) ?></small></div></div>
            <div class="mp-rating"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="23" fill="#FC3F1D"/><path fill="#fff" d="M27 12h-4c-6 0-9 3-9 8 0 4 2 6 6 9l-7 10h6l7-11-3-2c-3-2-4-3-4-6 0-2 2-4 5-4h3v23h5V12z"/></svg><div><strong>Яндекс <span class="mp-score"><span aria-hidden="true">★</span> <?= number_format($ratings['yandex']['score'], 1, ',', '') ?></span></strong><small>На основании <?= $reviewLabel($ratings['yandex']['count']) ?></small></div></div>
          </div>
