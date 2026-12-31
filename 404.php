<?php
require __DIR__ . '/includes/functions.php';
http_response_code(404);
$pageTitle = 'Page not found | Engineering Excellence | The Final Leap';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="robots" content="noindex">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<main class="notfound">
  <a class="logo" href="/"><?= brand_logo(true) ?></a>
  <h1>That page took a leap somewhere else.</h1>
  <p class="lede">The address may have changed. Everything about Engineering Excellence lives on one page.</p>
  <div class="hero-cta"><a class="btn brand" href="/">Go to the guide</a><a class="btn" href="<?= e(cfg('main_url')) ?>">Visit thefinalleap.top</a></div>
</main>
</body>
</html>
