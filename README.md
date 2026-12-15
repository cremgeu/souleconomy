# souleconomy.cz – statická PHP verze

Převod původní React SPA (AI builder „vibe“) na serverově renderovaný PHP web. Vzhled je 1:1 (převzaté CSS a vyrenderované HTML), každá stránka má ale vlastní HTML ze serveru, takže ji vidí Google i AI crawlery.

## Požadavky
PHP 8.1+ (Apache s mod_rewrite nebo nginx). Na Plesku stačí výchozí hosting Apache + nginx proxy, `.htaccess` funguje.

## Nasazení na Plesk
1. V Plesku napojte repozitář `cremgeu/souleconomy` (Git → nasazení do `httpdocs/`, větev `main`), nebo obsah nahrajte ručně. `dev-router.php` a `README.md` jsou přes `.htaccess` z webu nedostupné.
2. Na serveru vytvořte `inc/config.local.php` (není v gitu) s tajným klíčem formuláře, případně s dalšími hodnotami, které chcete přepsat:
   ```php
   <?php
   return [
       'form_secret' => 'sem-dlouhy-nahodny-retezec',   // např. výstup: php -r "echo bin2hex(random_bytes(24));"
       // 'ga4_id' => 'G-XXXXXXXXXX',
   ];
   ```
   V `inc/config.php` zkontrolujte `mail_from` (adresa na doméně se správným SPF), případně doplňte `youtube`.
3. Ověřte: `/`, `/metodika`, `/neexistuje` (musí vrátit 404), `/sitemap.xml`, `/robots.txt`, `/llms.txt`.
4. V Google Search Console odešlete `https://souleconomy.cz/sitemap.xml` a u klíčových URL požádejte o indexaci.

### Pouze nginx (bez Apache)
Do „Additional nginx directives“:
```
location ~ ^/(inc|pages|data)/ { return 404; }
location = /sitemap.xml { rewrite ^ /sitemap.php last; }
location = /kontakt-odeslat { rewrite ^ /contact.php last; }
location / { try_files $uri $uri/ /index.php?$query_string; }
```

## Struktura
| Cesta | Obsah |
|---|---|
| `index.php` | router + layout (title, description, canonical, OG, JSON-LD) |
| `data/topics.json` | témata pro firmy: kategorie, **lektoři, kteří téma vedou** (ověřit s klientem), související témata |
| `data/references.json` | reference klientů (úvodní stránka, Pro firmy, profily lektorů) |
| `inc/components.php` | sdílené bloky: karty lektorů/témat/referencí, „Jak spolupráce probíhá“, drobečky, doplňky detailu tématu, lektora a článku |
| `assets/metodika-soul-economy.pdf` | metodika na jedné stránce (ke stažení na /metodika) |
| `data/pages.json` | seznam stránek: route → title, description, H1, typ, datum, obrázek |
| `pages/*.php` | obsah jednotlivých stránek (HTML převzaté z původního webu) |
| `inc/header.php`, `inc/footer.php` | hlavička s menu, patička |
| `inc/contact-section.php`, `contact.php` | kontaktní formulář (honeypot + podpis + časová kontrola, `mail()`) |
| `inc/cookie-banner.html`, `inc/cookie-modal.php` | cookie lišta a nastavení; GA4 se načte až po souhlasu |
| `inc/functions.php` | helpery, JSON-LD (Organization, Person, BlogPosting, Service, BreadcrumbList) |
| `sitemap.php` | `/sitemap.xml` generovaná ze `data/pages.json` |
| `llms.txt`, `robots.txt` | pro AI vyhledávače a crawlery |
| `assets/css/app.css` | původní Tailwind CSS (nesahat, jen nahrazovat) |
| `assets/css/site.css`, `assets/js/site.js` | doplňky: formulář, karusel, menu, filtr referencí, cookies |
| `assets/fonts/`, `assets/css/fonts.css` | lokálně hostované fonty EB Garamond a Hanken Grotesk (bez Google Fonts) |
| `img/` | obrázky převedené do WebP (35 MB → cca 2 MB) |

## Nová stránka (např. článek na blogu)
1. Vytvořte `pages/blog__nazev-clanku.php` (zkopírujte existující článek a upravte text).
2. Do `data/pages.json` přidejte záznam s `title`, `description`, `h1`, `file`, `type: "article"`, `published`, `lastmod`.
3. Doplňte odkaz na výpis v `pages/blog.php` (a případně na úvodní stránce).
Sitemap i JSON-LD se aktualizují automaticky.

## Měření (GA4)
Po vyplnění `ga4_id` a souhlasu s analytickými cookies se odesílají události:
`generate_lead` (odeslaná poptávka), `form_submit`, `contact_click` (telefon/e-mail), `cta_click` (parametr `cta` = místo tlačítka: header, topic, lecturer, process, mbar-call, methodology-pdf…), `topic_filter`.
V GA4 označte `generate_lead` jako klíčovou událost.

## Lokální test
```
php -S localhost:8000 dev-router.php
```

## Známé TODO
- Logo `img/logo.png` má jen 200×80 px s tmavým pozadím. Ideálně dodat SVG nebo PNG s průhledností ve 2× rozlišení.
- Na úvodní stránce a v metodice jsou statistiky (97 %, 500+, 3x), které stojí za ověření a sjednocení.
