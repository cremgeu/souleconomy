<?php
// Jen pro lokální test: php -S localhost:8000 dev-router.php  (na Plesku se nepoužívá, řeší to .htaccess)
$p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($p === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
if ($p === '/kontakt-odeslat') { require __DIR__ . '/contact.php'; return true; }
if (preg_match('#^/(inc|pages|data)(/|$)#', $p)) { http_response_code(404); return true; }
if ($p !== '/' && is_file(__DIR__ . $p)) { return false; }
require __DIR__ . '/index.php';
