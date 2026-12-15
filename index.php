<?php
declare(strict_types=1);
require __DIR__ . '/inc/functions.php';

$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$path = '/' . trim(preg_replace('#/+#', '/', $path), '/');

// Kanonické URL: bez koncového lomítka a bez /index.php
if ($path === '/index.php' || ($path !== '/' && str_ends_with((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'))) {
    $target = $path === '/index.php' ? '/' : $path;
    $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $target . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

$pages = pages();
if (isset($pages[$path])) {
    $route = $path;
    $page = $pages[$path];
    $is404 = false;
} else {
    http_response_code(404);
    $route = $path;
    $page = ['title' => 'Stránka nenalezena | Soul Economy', 'description' => 'Požadovaná stránka neexistuje.',
             'h1' => 'Stránka nenalezena', 'file' => '404.php', 'type' => 'page', 'lastmod' => ''];
    $is404 = true;
}
$GLOBALS['current_route'] = $route;
$canonical = abs_url($route);
$ogImage = abs_url($page['image'] ?? '/img/og-image.jpg');
$sent = ($_GET['odeslano'] ?? '') === '1';
$formError = (string)($_GET['chyba'] ?? '');

header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="cs" class="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<?php if ($is404): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">
<?php endif; ?>
<meta property="og:type" content="<?= $page['type'] === 'article' ? 'article' : 'website' ?>">
<meta property="og:site_name" content="Soul Economy">
<meta property="og:locale" content="cs_CZ">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<?php if (!empty($page['published'])): ?>
<meta property="article:published_time" content="<?= e($page['published']) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0a1424">
<link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32.png">
<link rel="icon" type="image/png" sizes="512x512" href="/img/favicon-512.png">
<link rel="apple-touch-icon" href="/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Hanken+Grotesk:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap">
<link rel="stylesheet" href="/assets/css/app.css?v=1">
<link rel="stylesheet" href="/assets/css/site.css?v=1">
<?php if (!$is404): ?>
<script type="application/ld+json"><?= json_encode(page_ld($route, $page), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endif; ?>
</head>
<body>
<a href="#obsah" class="skip-link">Přeskočit na obsah</a>
<div class="relative min-h-screen overflow-x-hidden bg-background text-foreground">
<?php require __DIR__ . '/inc/header.php'; ?>
<main id="obsah">
<?php require __DIR__ . '/pages/' . $page['file']; ?>
</main>
<?php require __DIR__ . '/inc/contact-section.php'; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
</div>
<?php readfile(__DIR__ . '/inc/cookie-banner.html'); ?>
<?php require __DIR__ . '/inc/cookie-modal.php'; ?>
<script>window.SE_GA4 = <?= json_encode(cfg('ga4_id')) ?>;</script>
<script src="/assets/js/site.js?v=1" defer></script>
</body>
</html>
