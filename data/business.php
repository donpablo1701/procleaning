<?php
if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
// Единые подтверждённые сведения о бизнесе. Не добавляем вымышленный офис, рейтинги или часы работы.
$business = [
    'url' => 'https://procleaning.by',
    'name' => 'ProCleaning',
    'master' => 'Вячеслав',
    'city' => 'Слуцк',
    'country' => 'Беларусь',
    'language' => 'ru-BY',
    'image' => '/img/master-976.webp',
];
