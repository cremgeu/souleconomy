<?php
/** Kontaktní sekce s formulářem – zobrazuje se na všech stránkách nad patičkou. */
$token = bin2hex(random_bytes(8));
$ts = time();
$sig = form_sig($token, $ts);
$errors = [
    'pole'  => 'Vyplňte prosím jméno, e-mail a zprávu.',
    'email' => 'Zkontrolujte prosím e-mailovou adresu.',
    'gdpr'  => 'Pro odeslání je potřeba souhlas se zpracováním osobních údajů.',
    'odesl' => 'Zprávu se nepodařilo odeslat. Napište nám prosím přímo na ' . cfg('email') . '.',
];

// Předvýběr zájmu podle stránky, ze které návštěvník přichází
$options = ['Firemní školení / workshop', 'Koučink nebo terapie pro mě', 'Mentoring manažera', 'Jiné'];
$preselect = 'Firemní školení / workshop';
if ($route === '/pro-jednotlivce' || $route === '/ivo-kotek') {
    $preselect = 'Koučink nebo terapie pro mě';
}
if (($page['type'] ?? '') === 'service') {
    $preselect = 'Téma: ' . $page['h1'];
    array_unshift($options, $preselect);
}
$isIndividual = $preselect === 'Koučink nebo terapie pro mě';
?>
<section id="kontakt" class="relative scroll-mt-24 border-t border-border py-16 sm:py-20">
  <div class="container-x">
    <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
      <div class="lg:col-span-5">
        <span class="eyebrow">Nezávazná konzultace</span>
        <h2 class="mt-4 font-display text-[1.75rem] sm:text-[2.2rem] font-medium leading-tight text-foreground">Pojďme probrat, co potřebujete.</h2>
        <p class="mt-5 text-[0.9375rem] sm:text-base font-light leading-relaxed text-foreground/90"><?= $isIndividual
            ? 'Napište pár vět o tom, co řešíte. Vše, co nám sdělíte, zůstává mezi námi.'
            : 'Napište nám pár vět o sobě nebo o svém týmu. Ozveme se zpravidla do dvou pracovních dnů.' ?></p>
        <ol class="se-steps mt-8">
          <li><strong>Ozveme se vám</strong><span>zpravidla do dvou pracovních dnů</span></li>
          <li><strong>Krátký úvodní hovor</strong><span>nezávazně, telefonicky nebo online</span></li>
          <li><strong><?= $isIndividual ? 'Domluvíme první setkání' : 'Pošleme návrh na míru' ?></strong><span><?= $isIndividual ? 'osobně nebo online' : 'program, rozsah a cenu' ?></span></li>
        </ol>
        <div class="mt-8 space-y-3 text-base font-bold text-foreground/90">
          <p><a class="inline-flex items-center gap-2 hover:text-primary" href="mailto:<?= e(cfg('email')) ?>"><?= icon('mail', 'h-4 w-4 text-primary') ?><?= e(cfg('email')) ?></a></p>
          <p><a class="inline-flex items-center gap-2 hover:text-primary" href="tel:<?= e(cfg('phone')) ?>"><?= icon('phone', 'h-4 w-4 text-primary') ?>+420 736 514 254</a></p>
        </div>
      </div>
      <div class="lg:col-span-7">
        <?php if ($sent): ?>
          <div class="se-alert se-alert-ok" role="status" data-lead-sent>Děkujeme, zpráva odešla. Ozveme se vám zpravidla do dvou pracovních dnů.</div>
        <?php elseif (isset($errors[$formError])): ?>
          <div class="se-alert se-alert-err" role="alert"><?= e($errors[$formError]) ?></div>
        <?php endif; ?>
        <?php if (!$sent): ?>
        <form class="se-form" method="post" action="/kontakt-odeslat" novalidate id="poptavka">
          <input type="hidden" name="back" value="<?= e($route) ?>">
          <input type="hidden" name="t" value="<?= e($token) ?>">
          <input type="hidden" name="ts" value="<?= $ts ?>">
          <input type="hidden" name="sig" value="<?= e($sig) ?>">
          <div class="se-hp" aria-hidden="true"><label>Nevyplňujte <input type="text" name="web" tabindex="-1" autocomplete="off"></label></div>
          <fieldset class="se-field se-choices" id="interest-group">
            <legend>Mám zájem o</legend>
            <div class="se-choice-list">
              <?php foreach ($options as $o): ?>
              <label class="se-choice<?= str_contains($o, ':') ? ' se-choice-wide' : '' ?>"><input type="radio" name="interest" value="<?= e($o) ?>"<?= $o === $preselect ? ' checked' : '' ?>><span><?= e($o) ?></span></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="se-row">
            <label class="se-field"><span>Jméno a příjmení *</span><input class="se-input" type="text" name="name" required autocomplete="name"></label>
            <label class="se-field"><span>E-mail *</span><input class="se-input" type="email" name="email" required autocomplete="email"></label>
          </div>
          <div class="se-row">
            <label class="se-field"><span>Telefon</span><input class="se-input" type="tel" name="phone" autocomplete="tel"></label>
            <label class="se-field"><span><?= $isIndividual ? 'Firma (nepovinné)' : 'Firma' ?></span><input class="se-input" type="text" name="company" autocomplete="organization"></label>
          </div>
          <label class="se-field"><span>Zpráva *</span><textarea class="se-input" name="message" rows="5" required placeholder="<?= $isIndividual ? 'Co teď řešíte a s čím byste chtěli pomoci?' : 'Kolik lidí, jaké téma nebo situace, případný termín…' ?>"></textarea></label>
          <label class="se-check"><input type="checkbox" name="gdpr" value="1" required> <span>Souhlasím se <a href="/ochrana-osobnich-udaju" class="text-primary underline underline-offset-2">zpracováním osobních údajů</a> za účelem vyřízení poptávky.</span></label>
          <button type="submit" class="btn btn-primary btn-lg mt-2">Odeslat poptávku</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
