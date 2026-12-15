<?php
// Základní nastavení webu Soul Economy.
// Hodnoty pro konkrétní server (tajné klíče, GA4) přepište v inc/config.local.php – ten se necommituje.
return [
    'base_url'      => 'https://souleconomy.cz',
    'site_name'     => 'Soul Economy',
    'company'       => 'Soul Economy s.r.o.',
    'ico'           => '29838355',
    'street'        => 'Na Výsluní 198',
    'city'          => 'Mirošovice',
    'zip'           => '251 66',
    'email'         => 'ivo@souleconomy.cz',
    'phone'         => '+420736514254',
    'linkedin'      => 'https://www.linkedin.com/in/ivo-kotek-aa341551/',
    'youtube'       => '',               // doplnit URL YouTube kanálu (pro JSON-LD sameAs)

    // Kontaktní formulář
    'mail_to'       => 'ivo@souleconomy.cz',
    'mail_from'     => 'web@souleconomy.cz', // musí být schránka/doména povolená v SPF serveru
    'mail_subject'  => 'Poptávka z webu souleconomy.cz',

    // Tajný klíč formuláře patří do inc/config.local.php (není v gitu), viz README
    'form_secret'   => '',

    // Měření – načte se až po souhlasu s analytickými cookies. Prázdné = vypnuto.
    'ga4_id'        => '',               // např. G-XXXXXXXXXX
];
