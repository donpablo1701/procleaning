# Технический паспорт ProCleaning
Дата сверки: 02.12.2026. Репозиторий: https://github.com/donpablo1701/procleaning, ветка main. Сайт: https://procleaning.by/. PHP, HTML, CSS, JS, SVG, WebP; локальные Nunito и Marck Script. Хостинг Hoster.by / ISPmanager и CRON git pull — по PROJECT-MEMORY.md, текущая работа отдельно не проверена.

## Документация
- PROJECT-STANDARD.md — стандарты.
- PROJECT-MEMORY.md — актуальное состояние.
- PROJECT-TASKS.md — план и контроль задач.
- PAGE-TEMPLATE.md — шаблон услуг.
- SERVICE-MAP.md — 23 услуги и интенты.
- SEO-README.md — SEO.
- IMAGE-REGISTRY.md — проверенные пути, размеры и назначения 107 иллюстраций 23 услуг.

## Архитектура
Корневые index.php, send.php, robots.txt, sitemap.xml. Плоские URL услуг /slug/index.php, блог /blog/slug/index.php и content.php. 23 услуги и 20 статей по дереву репозитория.
components/ — контент и общие head.php, seo.php, header.php, mobile-menu.php, footer.php, widgets.php, modals.php, scripts.php, contact-cta.php, form-context.php, ratings.php.
css/ — style.css, fonts.css, service.css и отдельные стили страниц.
js/ — script.js, calculator.js, price-render.js, prices-page.js, works.js, thanks.js.
data/ — contacts.php, business.php, prices.js, blog.php, faq.php, ratings.php, reviews.php, works.php.
img/services/ — иллюстрации; img/works/ — реальные работы; img/reviews/ — отзывы; img/blog/ — статьи. fonts/ — локальные шрифты.
Дополнительные маршруты: /, /uslugi/, /ceny/, /kalkulyator/, /o-mastere/, /primery-rabot/, /otzyvy/, /kontakty/, /voprosy-i-otvety/, /blog/, /spasibo/.

## Порядок работы и план
В каждом новом чате сначала открыть этот репозиторий и актуальные файлы main. Сверить действующие инструкции и соответствующую документацию. История чатов не заменяет код. Не менять утверждённые общие компоненты без согласования.
1. Наполнение иллюстрациями по IMAGE-REGISTRY.md: сверять код перед каждым архивом, реальные референсы, отдельные фото без людей, WebP, проверка ZIP. Реальные работы и отзывы не трогать без поручения.
2. Отмечать подтверждённую загрузку и отображение, не путать наличие .gitkeep с наличием фото на хостинге.
3. Остальные задачи вести в PROJECT-TASKS.md; порядок выбирает заказчик.
4. После существенных изменений в том же рабочем цикле обновлять соответствующие документы, заменять устаревшие сведения. Не создавать новые дубли плана.
5. Перед запуском проверить живой сайт, формы, аналитику, SEO, адаптивность, ссылки и безопасность. Не хранить секреты в публичном репозитории. Закрыть служебные документы от веб-доступа.
Если доступ или проверка невозможны, сообщать об этом. Не выдавать предположения за факты.
