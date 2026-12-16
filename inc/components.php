<?php
/**
 * Znovupoužitelné bloky webu (lektoři, témata, reference, proces, drobečky).
 * Data: data/pages.json, data/topics.json, data/references.json
 */
declare(strict_types=1);

function data_json(string $name): array
{
    static $cache = [];
    return $cache[$name] ??= json_decode((string)file_get_contents(__DIR__ . "/../data/$name.json"), true, 512, JSON_THROW_ON_ERROR);
}

function icon(string $name, string $class = 'h-4 w-4'): string
{
    $paths = [
        'arrow-right' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'arrow-up-right' => '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'quote' => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
        'check' => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>',
        'chevron' => '<path d="m9 18 6-6-6-6"/>',
        'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
        'youtube' => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
    ];
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . e($class) . '" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

/* ------------------------------------------------------------ osoby */

function person(string $route): ?array
{
    $p = pages()[$route] ?? null;
    if (!$p) {
        return null;
    }
    $isIvo = $route === '/ivo-kotek';
    return [
        'url'   => $route,
        'name'  => $isIvo ? 'Ivo Kotek' : $p['h1'],
        'role'  => $p['jobTitle'] ?? '',
        'photo' => $isIvo ? '/img/ivo-kotek-portret.webp' : ($p['image'] ?? ''),
    ];
}

function lecturer_card(string $route, string $size = 'md'): string
{
    $l = person($route);
    if (!$l) {
        return '';
    }
    $h = $size === 'sm' ? 'h-16 w-16' : 'h-20 w-20';
    return '<a href="' . e($l['url']) . '" class="group flex items-center gap-4 rounded-2xl border border-white/15 bg-white/[0.02] p-4 transition-colors hover:border-primary/50 hover:bg-white/[0.04]">'
        . '<img src="' . e($l['photo']) . '" alt="' . e($l['name']) . '" width="80" height="100" loading="lazy" decoding="async" class="' . $h . ' shrink-0 rounded-xl object-cover object-[center_20%]">'
        . '<span class="min-w-0"><span class="block font-display text-lg font-medium leading-tight text-white group-hover:text-primary">' . e($l['name']) . '</span>'
        . '<span class="mt-1 block text-sm leading-snug text-foreground/80">' . e($l['role']) . '</span>'
        . '<span class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-primary">Profil lektora ' . icon('arrow-right', 'h-3.5 w-3.5') . '</span></span></a>';
}

/* ------------------------------------------------------------ témata */

function topic_card(string $route): string
{
    $t = data_json('topics')[$route] ?? null;
    if (!$t) {
        return '';
    }
    return '<a href="' . e($route) . '" class="group flex h-full flex-col justify-between rounded-2xl border border-white/15 bg-white/[0.02] p-6 transition-colors hover:border-primary/50 hover:bg-white/[0.04]">'
        . '<span><span class="text-[0.7rem] font-bold uppercase tracking-[0.16em] text-primary">' . e($t['category']) . '</span>'
        . '<span class="mt-2 block font-display text-xl font-medium leading-snug text-white">' . e($t['title']) . '</span></span>'
        . '<span class="mt-5 inline-flex items-center gap-1 text-xs font-medium text-primary">Detail tématu ' . icon('arrow-up-right', 'h-3.5 w-3.5') . '</span></a>';
}

/** Skupiny kategorií pro filtr v katalogu témat. */
function topic_groups(): array
{
    return [
        'vedeni'     => ['label' => 'Vedení lidí a týmy', 'cats' => ['Vedení lidí', 'Týmy & Kultura', 'Strategie & Facilitace']],
        'komunikace' => ['label' => 'Komunikace a obchod', 'cats' => ['Komunikace', 'Obchod & Vyjednávání']],
        'efektivita' => ['label' => 'Osobní efektivita a zdraví', 'cats' => ['Osobní efektivita', 'Duševní zdraví', 'Nástroje & Efektivita']],
        'hr'         => ['label' => 'HR a bezpečnost', 'cats' => ['Nábory & HR', 'Bezpečnost & Krize']],
    ];
}

function topic_group_of(string $category): string
{
    foreach (topic_groups() as $key => $g) {
        if (in_array($category, $g['cats'], true)) {
            return $key;
        }
    }
    return '';
}

/* ------------------------------------------------------------ reference */

function reference_card(array $r, bool $compact = false): string
{
    $quote = $r['quote'];
    if ($compact && mb_strlen($quote) > 260) {
        $quote = rtrim(mb_substr($quote, 0, 250), " ,.;–") . '…“';
    }
    $who = trim($r['position'] . ($r['company'] !== '' ? ' — ' . $r['company'] : ''));
    $lect = $r['lecturer_url'] !== ''
        ? '<a href="' . e($r['lecturer_url']) . '" class="text-primary hover:underline">' . e($r['lecturer']) . '</a>'
        : e($r['lecturer']);
    return '<figure class="flex h-full flex-col justify-between rounded-2xl border border-white/15 bg-white/[0.02] p-6 sm:p-8">'
        . '<blockquote>' . icon('quote', 'h-6 w-6 text-primary/70') . '<p class="mt-4 text-[0.95rem] sm:text-base font-light italic leading-relaxed text-foreground/90">' . e($quote) . '</p></blockquote>'
        . '<figcaption class="mt-6 border-t border-white/10 pt-5"><span class="block font-display text-lg font-medium text-white">' . e($r['name']) . '</span>'
        . '<span class="mt-0.5 block text-sm text-foreground/80">' . e($who) . '</span>'
        . ($r['lecturer'] !== '' ? '<span class="mt-2 block text-xs text-muted-foreground">Lektor: ' . $lect . '</span>' : '')
        . '</figcaption></figure>';
}

/* ------------------------------------------------------------ bloky stránek */

function section_head(string $eyebrow, string $title, string $intro = ''): string
{
    return '<span class="eyebrow">' . e($eyebrow) . '</span><h2 class="mt-3 font-display text-[1.75rem] sm:text-[2.2rem] font-medium leading-tight text-white">' . e($title) . '</h2>'
        . ($intro !== '' ? '<p class="mt-4 max-w-2xl text-[0.9375rem] sm:text-base font-light leading-relaxed text-foreground/90">' . e($intro) . '</p>' : '');
}

/** Jak spolupráce probíhá – úvodní stránka a Pro firmy. */
function process_section(): string
{
    $steps = [
        ['Úvodní hovor', 'Krátký nezávazný rozhovor o tom, co ve firmě nebo u sebe řešíte a čeho chcete dosáhnout.'],
        ['Diagnostika a návrh', 'Pojmenujeme, jaké chování chcete vidět v praxi, a navrhneme program na míru vašim lidem.'],
        ['Trénink v praxi', 'Interaktivní workshopy a koučink s kazuistikami z vašeho prostředí, žádné teoretické přednášky.'],
        ['Převod do praxe', 'Akční kroky pro každého účastníka a možnost follow-upu po 30–90 dnech.'],
    ];
    $html = '<section class="relative border-t border-white/10 py-14 sm:py-20" id="jak-to-probiha"><div class="container-x">'
        . section_head('Jak spolupráce probíhá', 'Od prvního hovoru ke změně, která vydrží')
        . '<ol class="mt-10 grid gap-px overflow-hidden rounded-2xl border border-white/15 bg-white/10 sm:grid-cols-2 lg:grid-cols-4">';
    foreach ($steps as $i => [$t, $d]) {
        $html .= '<li class="bg-background p-6 sm:p-8"><span class="font-display text-3xl font-medium text-primary">' . ($i + 1) . '</span>'
            . '<h3 class="mt-3 font-display text-xl font-medium text-white">' . e($t) . '</h3>'
            . '<p class="mt-2 text-sm font-light leading-relaxed text-foreground/85">' . e($d) . '</p></li>';
    }
    return $html . '</ol><div class="mt-8"><a href="#kontakt" class="btn btn-primary" data-cta="process">Domluvit úvodní hovor ' . icon('arrow-right') . '</a></div></div></section>';
}

/** Vybrané reference – úvodní stránka. */
function testimonials_section(array $names): string
{
    $refs = array_values(array_filter(data_json('references'), fn($r) => in_array($r['name'], $names, true)));
    usort($refs, fn($a, $b) => array_search($a['name'], $names, true) <=> array_search($b['name'], $names, true));
    $html = '<section class="relative border-t border-white/10 py-14 sm:py-20"><div class="container-x"><div class="flex flex-wrap items-end justify-between gap-4">'
        . '<div>' . section_head('Reference', 'Co říkají HR manažeři a lídři firem') . '</div>'
        . '<a href="/reference" class="group inline-flex items-center gap-2 text-sm font-medium text-primary hover:opacity-80">Všechny reference ' . icon('arrow-right', 'h-4 w-4 transition-transform group-hover:translate-x-1') . '</a></div>'
        . '<div class="mt-10 grid gap-6 md:grid-cols-3">';
    foreach ($refs as $r) {
        $html .= reference_card($r, true);
    }
    return $html . '</div></div></section>';
}

/** Doplňky detailu tématu: lektoři + související témata. */
function topic_extras(string $route): string
{
    $t = data_json('topics')[$route] ?? null;
    if (!$t) {
        return '';
    }
    $html = '<section class="container-x mt-16 sm:mt-20"><div class="grid gap-12 lg:grid-cols-[1.8fr_1fr]"><div>'
        . '<h2 class="font-display text-2xl font-medium text-white">Kdo téma vede</h2>';
    if ($t['lecturers']) {
        $html .= '<div class="mt-6 grid gap-4 sm:grid-cols-2">';
        foreach ($t['lecturers'] as $l) {
            $html .= lecturer_card($l);
        }
        $html .= '</div>';
    } else {
        $html .= '<p class="mt-4 text-base font-light text-foreground/90">Lektora vybereme podle zaměření a úrovně vašeho týmu. <a href="/lektori" class="text-primary underline underline-offset-2">Poznejte lektorský tým</a>.</p>';
    }
    $html .= '</div></div><div class="mt-16"><h2 class="font-display text-2xl font-medium text-white">Související témata</h2><div class="mt-6 grid gap-4 sm:grid-cols-3">';
    foreach ($t['related'] as $r) {
        $html .= topic_card($r);
    }
    return $html . '</div></div></section>';
}

/** Doplňky profilu lektora: témata, která vede, a jeho reference. */
function lecturer_extras(string $route): string
{
    $p = person($route);
    $topics = array_keys(array_filter(data_json('topics'), fn($t) => in_array($route, $t['lecturers'], true)));
    $refs = array_values(array_filter(data_json('references'), fn($r) => $r['lecturer_url'] === $route));
    $html = '<section class="border-t border-white/10 py-14 sm:py-16"><div class="container-x">';
    if ($topics) {
        $html .= '<h2 class="font-display text-2xl sm:text-3xl font-medium text-white">Témata, která ' . ($route === '/ivo-kotek' ? 'vedu' : 'vede') . '</h2><div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">';
        foreach ($topics as $t) {
            $html .= topic_card($t);
        }
        $html .= '</div>';
    }
    if ($refs) {
        $html .= '<h2 class="' . ($topics ? 'mt-14 ' : '') . 'font-display text-2xl sm:text-3xl font-medium text-white">Reference</h2><div class="mt-6 grid gap-6 md:grid-cols-2">';
        foreach (array_slice($refs, 0, 4) as $r) {
            $html .= reference_card($r, true);
        }
        $html .= '</div>' . (count($refs) > 4 ? '<p class="mt-6"><a href="/reference" class="text-sm font-medium text-primary hover:underline">Všechny reference →</a></p>' : '');
    }
    $html .= '<div class="mt-12 flex flex-col gap-4 rounded-2xl border border-primary/30 bg-primary/5 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">'
        . '<p class="font-display text-xl font-medium text-white">Chcete ' . ($route === '/ivo-kotek' ? 'se mnou spolupracovat' : 'pozvat lektora ' . e($p['name']) . ' do vaší firmy') . '?</p>'
        . '<a href="#kontakt" class="btn btn-primary shrink-0" data-topic="' . e('Lektor: ' . $p['name']) . '" data-cta="lecturer">' . ($route === '/ivo-kotek' ? 'Domluvit konzultaci' : 'Poptat lektora') . ' ' . icon('arrow-right') . '</a></div>';
    return $html . '</div></section>';
}

/** Konec článku: autor + související témata. */
function article_extras(string $route): string
{
    $map = [
        '/blog/co-je-dusevni-energie-a-proc-ma-v-praci-svou-ekonomiku' => ['/pro-firmy/stress-management', '/pro-firmy/prioritizace-a-time-management'],
        '/blog/proc-v-narocne-chvili-nepouzijeme-to-co-davno-vime' => ['/pro-firmy/komunikace-v-emocne-narocnych-situacich', '/pro-firmy/manazerske-workshopy'],
        '/blog/kam-mizi-energie-manazera-7-mist-kde-ji-utracime-anez-si-toho-vsimneme' => ['/pro-firmy/prioritizace-a-time-management', '/pro-firmy/stress-management'],
    ];
    $html = '<section class="container-x"><div class="mx-auto max-w-3xl">'
        . '<div class="flex flex-col gap-5 rounded-2xl border border-white/15 bg-white/[0.02] p-6 sm:flex-row sm:items-center sm:p-8">'
        . '<img src="/img/ivo-kotek-portret.webp" alt="Ivo Kotek" width="96" height="120" loading="lazy" class="h-24 w-24 shrink-0 rounded-xl object-cover object-top">'
        . '<div><span class="eyebrow">Autor článku</span><p class="mt-2 font-display text-xl font-medium text-white">Ivo Kotek</p>'
        . '<p class="mt-1 text-sm font-light leading-relaxed text-foreground/85">Kouč, terapeut a zakladatel Soul Economy. Více než 28 let pracuje s lidmi, jejich rozvojem a výkonem; 800 hodin psychoterapeutického výcviku PCA.</p>'
        . '<a href="/ivo-kotek" class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary hover:underline">Více o autorovi ' . icon('arrow-right', 'h-3.5 w-3.5') . '</a></div></div>';
    if (!empty($map[$route])) {
        $html .= '<div class="mt-10"><h2 class="font-display text-2xl font-medium text-white">Chcete to s týmem řešit v praxi?</h2>'
            . '<p class="mt-2 text-sm font-light text-foreground/85">Na tohle téma navazují workshopy:</p><div class="mt-5 grid gap-4 sm:grid-cols-2">';
        foreach ($map[$route] as $t) {
            $html .= topic_card($t);
        }
        $html .= '</div></div>';
    }
    return $html . '</div></section>';
}

/* ------------------------------------------------------------ drobečky */

function breadcrumbs_html(string $route): string
{
    $parts = explode('/', trim($route, '/'));
    if (count($parts) < 2) {
        return '';
    }
    $parent = '/' . $parts[0];
    $labels = ['/pro-firmy' => 'Pro firmy', '/lektori' => 'Lektoři', '/blog' => 'Blog'];
    $cur = pages()[$route]['h1'] ?? '';
    return '<nav aria-label="Drobečková navigace" class="se-crumbs"><ol>'
        . '<li><a href="/">Úvod</a></li>'
        . '<li><a href="' . e($parent) . '">' . e($labels[$parent] ?? $parts[0]) . '</a></li>'
        . '<li aria-current="page">' . e($cur) . '</li></ol></nav>';
}

/* ------------------------------------------------------------ důvěřují nám */

/** Firmy v pásu „Důvěřují nám“: [název, soubor v img/klienti, šířka, výška, autor reference]. */
function trust_companies(): array
{
    return [
        ['IBM', 'ibm', 299, 120, 'Mgr. Bc. Martina Lebedová'],
        ['Raiffeisen stavební spořitelna', 'raiffeisen-ss', 480, 91, 'Mirka Blehová'],
        ['Generali Česká pojišťovna', 'generali', 480, 75, 'Šárka Barnová'],
        ['Capgemini Engineering', 'capgemini', 480, 107, 'Ilona Viznerová'],
        ['Česká spořitelna', 'csas', 266, 120, 'Monika Trsková'],
        ['Toyota', 'toyota', 166, 120, ''],
        ['AGC', 'agc', 345, 120, 'Michaela Zachariášová'],
        ['Mountfield', 'mountfield', 480, 82, ''],
        ['ICZ', 'icz', 238, 120, 'Jana Sýkorová'],
        ['Veracomp', 'veracomp', 480, 105, 'Štěpán Feik'],
        ['FIAMM', 'fiamm', 251, 120, 'Klára Hrotková'],
        ['Sprinx Systems', 'sprinx', 322, 120, 'Jiří Jinger'],
        ['CREMG Czech', 'cremg', 463, 120, ''],
    ];
}

function ref_anchor(string $name): string
{
    // bez závislosti na iconv/locale serveru
    $s = strtr(mb_strtolower($name), ['á' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'ě' => 'e', 'í' => 'i', 'ň' => 'n',
        'ó' => 'o', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ú' => 'u', 'ů' => 'u', 'ý' => 'y', 'ž' => 'z']);
    return 'ref-' . trim((string)preg_replace('/[^a-z0-9]+/', '-', $s), '-');
}

function trust_section(): string
{
    $html = '<section class="se-trust" aria-labelledby="trust-h"><div class="container-x">'
        . '<div class="se-trust-hd"><div><span class="eyebrow">Důvěřují nám</span>'
        . '<h2 id="trust-h" class="mt-2 font-display text-[1.75rem] sm:text-[2.2rem] font-medium leading-tight text-white">Firmy, se kterými pracujeme</h2></div>'
        . '<p>Rozvoj manažerů a týmů pro firmy z IT, financí, průmyslu i obchodu. U většiny si můžete přečíst jejich referenci.</p></div>'
        . '<ul class="se-trust-grid">';
    foreach (trust_companies() as $i => [$name, $file, $w, $h, $ref]) {
        // optické vyrovnání velikosti: široká loga nižší, kompaktní vyšší
        $boost = ['generali' => 1.35, 'veracomp' => 1.1, 'raiffeisen-ss' => 1.5, 'capgemini' => 1.2][$file] ?? 1;
        $height = (int)round(max(24, min(60, 38 * sqrt(3 / ($w / $h)) * $boost)));
        $inner = '<img src="/img/klienti/' . e($file) . '.png" alt="' . e($name) . '" width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async" style="height:' . $height . 'px">'
            . ($ref !== '' ? '<span class="se-trust-ref">Reference →</span>' : '');
        $html .= '<li class="se-rv" style="transition-delay:' . ($i * 50) . 'ms">'
            . ($ref !== '' ? '<a href="/reference#' . ref_anchor($ref) . '" title="' . e($name) . ' – přečíst referenci">' . $inner . '</a>' : '<span class="se-trust-in" title="' . e($name) . '">' . $inner . '</span>')
            . '</li>';
    }
    $html .= '<li class="se-rv se-trust-cta" style="transition-delay:' . (count(trust_companies()) * 50) . 'ms"><a href="#kontakt" data-cta="trust">'
        . '<span class="font-display text-xl text-white">Vaše firma?</span><span class="mt-1 text-xs font-semibold uppercase tracking-widest text-primary">Domluvit konzultaci →</span></a></li>';
    return $html . '</ul></div></section>';
}
