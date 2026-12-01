<?php
if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
// Единый список опубликованных статей. Добавлять только после создания страницы.
// Формат: ['slug'=>'nazvanie-stati','title'=>'Заголовок','excerpt'=>'Анонс','image'=>'/img/blog/nazvanie-stati.webp','alt'=>'Описание фотографии'].
$blogArticles = [];
// Режим разработки: 20 пустых карточек. Перед запуском отключить.
$blogPreview = true;
$blogPreviewCount = 20;
