<?php
$pageTitle = isset($pageTitle) ? $pageTitle : 'Engineering Excellence | The Final Leap';
$pageDesc  = isset($pageDesc) ? $pageDesc : 'Engineering Excellence by The Final Leap: 37 DORA, developer-experience, flow, people and AI metrics with published formulas, role-based action plans and a 90-day rollout. Make engineering excellence measurable, explainable and fundable.';
$canonical = rtrim(cfg('site_url'), '/') . '/';
$ga = cfg('ga_id');
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#1D1A4E">
<meta name="color-scheme" content="light dark">
<meta property="og:type" content="website">
<meta property="og:site_name" content="The Final Leap">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($canonical) ?>assets/img/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDesc) ?>">
<meta name="twitter:image" content="<?= e($canonical) ?>assets/img/og-image.png">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto+Flex:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap">
<script src="https://thefinalleap.top/shared/v1/bar.js" defer data-legal="off"></script>
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<script>
/* Apply the saved theme before first paint to avoid a flash. */
(function(){try{var t=localStorage.getItem('ee-theme');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t)}}catch(e){}})();
</script>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => rtrim(cfg('main_url'), '/') . '/#org',
            'name' => 'The Final Leap',
            'url' => cfg('main_url'),
            'email' => cfg('email'),
            'telephone' => cfg('phone'),
            'slogan' => 'The Final Leap Towards 10x Engineering',
        ],
        [
            '@type' => 'Service',
            'name' => 'Engineering Excellence',
            'serviceType' => 'Engineering productivity, DORA metrics and AI value measurement',
            'provider' => ['@id' => rtrim(cfg('main_url'), '/') . '/#org'],
            'url' => $canonical,
            'description' => $pageDesc,
            'areaServed' => ['India', 'United States', 'Europe', 'Asia Pacific'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
<?php if ($ga): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?= e($ga) ?>');</script>
<?php endif; ?>
</head>
