<?php
if (!defined('PROCLEANING_PAGE')) { http_response_code(404); exit; }
require __DIR__ . '/../data/business.php';
// Безопасное значение для служебной страницы; новые публичные страницы задают путь явно.
$pagePath = $pagePath ?? '/';
// Канонический путь задаётся явно каждой страницей, без параметров запроса.
$seoEscape = static function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
$base = $business['url'];
$url = $base . $pagePath;
$websiteId = $base . '/#website';
$businessId = $base . '/#business';
$personId = $base . '/o-mastere/#person';
$indexable = $pageIndexable ?? true;
$schema = [
    ['@type'=>'WebSite','@id'=>$websiteId,'url'=>$base.'/','name'=>$business['name'],'inLanguage'=>$business['language'],'publisher'=>['@id'=>$businessId]],
    ['@type'=>'LocalBusiness','@id'=>$businessId,'name'=>$business['name'],'url'=>$base.'/','telephone'=>$phone,
     'areaServed'=>['@type'=>'City','name'=>$business['city'],'containedInPlace'=>['@type'=>'Country','name'=>$business['country']]]],
];
$page = ['@type'=>$pageType ?? 'WebPage','@id'=>$url.'#webpage','url'=>$url,'name'=>$pageTitle,'description'=>$pageDescription,'inLanguage'=>$business['language'],'isPartOf'=>['@id'=>$websiteId],'about'=>['@id'=>$businessId]];
if (!empty($pageBreadcrumb)) {
    $crumbId = $url.'#breadcrumb';
    $page['breadcrumb'] = ['@id'=>$crumbId];
    $crumbItems = [
        ['@type'=>'ListItem','position'=>1,'name'=>'Главная','item'=>$base.'/'],
        ['@type'=>'ListItem','position'=>2,'name'=>$pageBreadcrumb,'item'=>$url],
    ];
    if (!empty($articleTitle)) {
        $crumbItems[1] = ['@type'=>'ListItem','position'=>2,'name'=>'Блог','item'=>$base.'/blog/'];
        $crumbItems[] = ['@type'=>'ListItem','position'=>3,'name'=>$articleTitle,'item'=>$url];
    }
    $schema[] = ['@type'=>'BreadcrumbList','@id'=>$crumbId,'itemListElement'=>$crumbItems];
}
if ($pagePath === '/o-mastere/') {
    $schema[] = ['@type'=>'Person','@id'=>$personId,'name'=>$business['master'],'jobTitle'=>'Частный мастер по уборке','url'=>$url,'image'=>$base.$business['image'],'worksFor'=>['@id'=>$businessId]];
    $page['mainEntity'] = ['@id'=>$personId];
}
// Только настоящие фотографии, доступные на сайте, без тестовых SVG.
if ($pagePath === '/primery-rabot/' && !empty($works)) {
    $images = [];
    foreach ($works as $work) {
        if (empty($work['src']) || strpos($work['src'], '/img/works/') !== 0 || !is_file(__DIR__.'/..'.$work['src'])) continue;
        $image = ['@type'=>'ImageObject','contentUrl'=>$base.$work['src']];
        if (!empty($work['alt'])) $image['description'] = $work['alt'];
        $images[] = $image;
    }
    if ($images) $page['image'] = $images;
}
// FAQ: извлекаем только опубликованные вопросы и ответы из серверного HTML.
if (!empty($pageContent)) {
    $questions = [];
    preg_match_all('~<details\\s+class="faq-item"[^>]*>.*?<span class="q-text">(.*?)</span>.*?<div class="faq-a">(.*?)</div>\\s*</details>~s', $pageContent, $matches, PREG_SET_ORDER);
    foreach ($matches as $match) {
        $plain = static function ($html) { return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')); };
        $questions[] = ['@type'=>'Question','name'=>$plain($match[1]),'acceptedAnswer'=>['@type'=>'Answer','text'=>$plain($match[2])]];
    }
    if ($questions) {
        $schema[] = ['@type'=>'FAQPage','@id'=>$url.'#faq','isPartOf'=>['@id'=>$page['@id']],'mainEntity'=>$questions];
        $page['hasPart'] = ['@id'=>$url.'#faq'];
    }
}
// Тематический FAQ: те же данные, что и в видимых карточках.
if ($pagePath === '/voprosy-i-otvety/' && !empty($faqGroups)) {
    $page['mainEntity'] = [];
    foreach ($faqGroups as $group) foreach ($group['items'] as [$question,$answer]) {
        $page['mainEntity'][] = ['@type'=>'Question','name'=>$question,'acceptedAnswer'=>['@type'=>'Answer','text'=>trim(html_entity_decode(strip_tags($answer), ENT_QUOTES | ENT_HTML5, 'UTF-8'))]];
    }
}
// Статьи блога: отдельная сущность BlogPosting и фактическая дата публикации.
if (!empty($articleTitle)) {
    $schema[] = ['@type'=>'BlogPosting','@id'=>$url.'#article','headline'=>$articleTitle,'description'=>$pageDescription,'image'=>$base.$articleImage,'datePublished'=>$articleDate,'author'=>['@type'=>'Person','@id'=>$personId,'name'=>$business['master'],'url'=>$base.'/o-mastere/'],'publisher'=>['@id'=>$businessId],'mainEntityOfPage'=>['@id'=>$page['@id']],'inLanguage'=>$business['language']];
    $page['mainEntity'] = ['@id'=>$url.'#article'];
}
$schema[] = $page;
?>
<!-- Общие SEO-метаданные: одинаковые канонические URL для поисковиков и соцсетей. -->
<link rel="canonical" href="<?= $seoEscape($url) ?>">
<meta name="robots" content="<?= $indexable ? 'index, follow, max-image-preview:large' : 'noindex, follow' ?>">
<meta property="og:type" content="<?= !empty($articleTitle) ? 'article' : 'website' ?>">
<meta property="og:locale" content="ru_BY">
<meta property="og:site_name" content="<?= $seoEscape($business['name']) ?>">
<meta property="og:title" content="<?= $seoEscape($pageTitle) ?>">
<meta property="og:description" content="<?= $seoEscape($pageDescription) ?>">
<meta property="og:url" content="<?= $seoEscape($url) ?>">
<meta property="og:image" content="<?= $seoEscape($base.($articleImage ?? $business['image'])) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $seoEscape($pageTitle) ?>">
<meta name="twitter:description" content="<?= $seoEscape($pageDescription) ?>">
<meta name="twitter:image" content="<?= $seoEscape($base.($articleImage ?? $business['image'])) ?>">
<link rel="icon" type="image/svg+xml" href="/img/favicon.svg">
<script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@graph'=>$schema], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
