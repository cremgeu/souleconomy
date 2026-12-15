<?php
declare(strict_types=1);

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cfg(string $key): string
{
    static $c = null;
    if ($c === null) {
        $c = require __DIR__ . '/config.php';
        $local = __DIR__ . '/config.local.php';
        if (is_file($local)) {
            $c = array_replace($c, require $local);
        }
    }
    return (string)($c[$key] ?? '');
}

function pages(): array
{
    static $p = null;
    $p ??= json_decode((string)file_get_contents(__DIR__ . '/../data/pages.json'), true, 512, JSON_THROW_ON_ERROR);
    return $p;
}

/** Podpis skrytých polí formuláře (ochrana proti robotům). */
function form_sig(string $token, int $ts): string
{
    return hash_hmac('sha256', $token . '|' . $ts, cfg('form_secret') ?: __DIR__);
}

function abs_url(string $path): string
{
    return rtrim(cfg('base_url'), '/') . $path;
}

/** Atributy aktivní položky hlavního menu. */
function nav_attr(string $href): string
{
    $cur = $GLOBALS['current_route'] ?? '';
    $active = $cur === $href || ($href !== '/' && str_starts_with($cur, $href . '/'))
        || ($href === '/lektori' && $cur === '/ivo-kotek');
    return $active ? 'aria-current="page" data-active="1"' : '';
}

function organization_ld(): array
{
    $same = array_values(array_filter([cfg('linkedin'), cfg('youtube')]));
    return [
        '@type'       => ['Organization', 'ProfessionalService'],
        '@id'         => abs_url('/#org'),
        'name'        => cfg('site_name'),
        'legalName'   => cfg('company'),
        'url'         => abs_url('/'),
        'logo'        => abs_url('/img/soul-economy-logo.png'),
        'image'       => abs_url('/img/og-image.jpg'),
        'email'       => cfg('email'),
        'telephone'   => cfg('phone'),
        'taxID'       => cfg('ico'),
        'identifier'  => ['@type' => 'PropertyValue', 'propertyID' => 'IČO', 'value' => cfg('ico')],
        'founder'     => ['@id' => abs_url('/ivo-kotek#person')],
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => cfg('street'),
            'addressLocality' => cfg('city'),
            'postalCode'      => cfg('zip'),
            'addressCountry'  => 'CZ',
        ],
        'areaServed'  => 'CZ',
        'knowsAbout'  => ['soft skills', 'koučink', 'leadership', 'stress management', 'komunikace', 'firemní vzdělávání', 'duševní energie'],
        'sameAs'      => $same,
    ];
}

function breadcrumbs_ld(string $route, array $page): ?array
{
    if ($route === '/') {
        return null;
    }
    $items = [['name' => 'Úvod', 'url' => '/']];
    $parts = explode('/', trim($route, '/'));
    if (count($parts) > 1) {
        $parent = '/' . $parts[0];
        $pp = pages()[$parent] ?? null;
        if ($pp) {
            $items[] = ['name' => $pp['h1'] ?: $parts[0], 'url' => $parent];
        }
    }
    $items[] = ['name' => $page['h1'], 'url' => $route];
    $list = [];
    foreach ($items as $i => $it) {
        $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $it['name'], 'item' => abs_url($it['url'])];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

function page_ld(string $route, array $page): array
{
    $graph = [
        organization_ld(),
        ['@type' => 'WebSite', '@id' => abs_url('/#web'), 'url' => abs_url('/'), 'name' => cfg('site_name'),
         'inLanguage' => 'cs-CZ', 'publisher' => ['@id' => abs_url('/#org')]],
    ];
    $url = abs_url($route);
    $img = isset($page['image']) ? abs_url($page['image']) : abs_url('/img/og-image.jpg');

    switch ($page['type']) {
        case 'article':
            $graph[] = [
                '@type' => 'BlogPosting', '@id' => $url . '#article', 'headline' => $page['h1'],
                'description' => $page['description'], 'image' => $img, 'url' => $url,
                'datePublished' => $page['published'] ?? null, 'dateModified' => $page['lastmod'],
                'inLanguage' => 'cs-CZ', 'mainEntityOfPage' => $url,
                'author' => isset($page['author'])
                    ? ['@type' => 'Person', '@id' => abs_url($page['author']), 'name' => 'Ivo Kotek', 'url' => abs_url('/ivo-kotek')]
                    : ['@id' => abs_url('/#org')],
                'publisher' => ['@id' => abs_url('/#org')],
            ];
            break;
        case 'person':
            $id = $route === '/ivo-kotek' ? abs_url('/ivo-kotek#person') : $url . '#person';
            $p = ['@type' => 'Person', '@id' => $id, 'name' => preg_replace('/^(Ing\.|Mgr\.|Bc\.)\s+/u', '', $page['h1']),
                  'jobTitle' => $page['jobTitle'] ?? '', 'url' => $url, 'image' => $img,
                  'worksFor' => ['@id' => abs_url('/#org')]];
            if ($route === '/ivo-kotek') {
                $p['sameAs'] = [cfg('linkedin')];
                $p['email'] = cfg('email');
            }
            $graph[] = $p;
            $graph[] = ['@type' => 'ProfilePage', 'url' => $url, 'mainEntity' => ['@id' => $id]];
            break;
        case 'service':
            $graph[] = [
                '@type' => 'Service', 'name' => $page['h1'], 'description' => $page['description'], 'url' => $url,
                'serviceType' => 'Firemní školení soft skills', 'provider' => ['@id' => abs_url('/#org')],
                'areaServed' => 'CZ', 'audience' => ['@type' => 'BusinessAudience'],
            ];
            break;
        default:
            $graph[] = ['@type' => 'WebPage', 'url' => $url, 'name' => $page['title'],
                        'description' => $page['description'], 'inLanguage' => 'cs-CZ',
                        'isPartOf' => ['@id' => abs_url('/#web')]];
    }
    if ($bc = breadcrumbs_ld($route, $page)) {
        $graph[] = $bc;
    }
    return ['@context' => 'https://schema.org', '@graph' => $graph];
}
