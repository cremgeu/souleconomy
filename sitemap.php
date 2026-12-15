<?php
declare(strict_types=1);
require __DIR__ . '/inc/functions.php';

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach (pages() as $route => $p) {
    $prio = $route === '/' ? '1.0' : (substr_count($route, '/') === 1 ? '0.8' : '0.6');
    echo '  <url><loc>', e(abs_url($route)), '</loc><lastmod>', e($p['lastmod']), '</lastmod><priority>', $prio, "</priority></url>\n";
}
echo '</urlset>', "\n";
