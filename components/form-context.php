<?php
// Общие скрытые поля источника заявки. Не заменяют выбранную услугу.
if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
?>
<input type="hidden" name="page_name" value="<?= htmlspecialchars((string) ($pageBreadcrumb ?? (!empty($isHome) ? 'Главная' : ($pageTitle ?? 'Страница сайта'))), ENT_QUOTES, 'UTF-8') ?>">
<input type="hidden" name="page_url" value="<?= htmlspecialchars((string) ($pagePath ?? '/'), ENT_QUOTES, 'UTF-8') ?>">
