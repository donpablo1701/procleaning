<?php
if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
// Загружайте фотографии в /img/works/ и добавляйте строки в массив в нужном порядке.
// Сначала фото до уборки, затем после. Alt описывает реальное содержание снимка.
// thumb — необязательная уменьшенная копия; если её нет, используется src.
// Пример (раскомментируйте только после загрузки соответствующих файлов):
$works = [
    // РЯД 1: четыре фотографии (две пары до/после). Скопируйте весь ряд для добавления ещё четырёх фото.
    // ['src'=>'/img/works/001-before.webp','alt'=>''],
    // ['src'=>'/img/works/002-after.webp','alt'=>''],
    // ['src'=>'/img/works/003-before.webp','alt'=>''],
    // ['src'=>'/img/works/004-after.webp','alt'=>''],

    // РЯД 2: четыре фотографии (две пары до/после). Скопируйте весь ряд для добавления ещё четырёх фото.
    // ['src'=>'/img/works/005-before.webp','alt'=>''],
    // ['src'=>'/img/works/006-after.webp','alt'=>''],
    // ['src'=>'/img/works/007-before.webp','alt'=>''],
    // ['src'=>'/img/works/008-after.webp','alt'=>''],

    // РЯД 3: четыре фотографии (две пары до/после). Скопируйте весь ряд для добавления ещё четырёх фото.
    // ['src'=>'/img/works/009-before.webp','alt'=>''],
    // ['src'=>'/img/works/010-after.webp','alt'=>''],
    // ['src'=>'/img/works/011-before.webp','alt'=>''],
    // ['src'=>'/img/works/012-after.webp','alt'=>''],

    // РЯД 4: четыре фотографии (две пары до/после). Скопируйте весь ряд для добавления ещё четырёх фото.
    // ['src'=>'/img/works/013-before.webp','alt'=>''],
    // ['src'=>'/img/works/014-after.webp','alt'=>''],
    // ['src'=>'/img/works/015-before.webp','alt'=>''],
    // ['src'=>'/img/works/016-after.webp','alt'=>''],

    // РЯД 5: четыре фотографии (две пары до/после). Скопируйте весь ряд для добавления ещё четырёх фото.
    // ['src'=>'/img/works/017-before.webp','alt'=>''],
    // ['src'=>'/img/works/018-after.webp','alt'=>''],
    // ['src'=>'/img/works/019-before.webp','alt'=>''],
    // ['src'=>'/img/works/020-after.webp','alt'=>''],

    // РЯД 6: четыре фотографии (две пары до/после). Скопируйте весь ряд для добавления ещё четырёх фото.
    // ['src'=>'/img/works/021-before.webp','alt'=>''],
    // ['src'=>'/img/works/022-after.webp','alt'=>''],
    // ['src'=>'/img/works/023-before.webp','alt'=>''],
    // ['src'=>'/img/works/024-after.webp','alt'=>''],
];
