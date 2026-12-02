<?php if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; } ?><!-- Подключение JavaScript после разметки: скрипт использует уже созданные элементы. -->
<!-- Общая база тарифов и подстановка цен по ключам data-price. -->
<script src="/data/prices.js?v=2"></script>
<script src="/js/price-render.js"></script>
<script src="/js/script.js?v=3"></script>

<?php if (!empty($pageScript)): ?>
<script src="<?= htmlspecialchars($pageScript, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endif; ?>
</body>
</html>
