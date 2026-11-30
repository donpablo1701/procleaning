<?php
// Общие контакты сайта. Телефон в международном формате без пробелов.
if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
$phone = '+375297752294';
$contacts = [
    'tel' => 'tel:' . $phone, // Ссылка для звонка.
    'display' => '+375 (29) 775-22-94', // Видимый номер.
    'viber' => 'viber://chat?number=' . rawurlencode($phone), // Viber использует тот же номер.
    'telegram' => 'https://t.me/', // Временная ссылка до получения адреса мастера.
];
