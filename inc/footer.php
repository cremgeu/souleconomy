<footer class="se-foot">
  <div class="container-x">
    <div class="se-foot-top">
      <div class="se-foot-brand">
        <a href="/" aria-label="Soul Economy – úvod"><img src="/img/soul-economy-logo.png" alt="Soul Economy" width="200" height="80" loading="lazy" decoding="async" class="se-foot-logo"></a>
        <p>Ekonomie duševní energie. Podporujeme jednotlivce, manažery i firmy v&nbsp;udržitelném růstu – s&nbsp;jasným cílem, přiměřeným tempem a&nbsp;měřitelnými výsledky.</p>
        <div class="se-foot-social">
          <a href="<?= e(cfg('linkedin')) ?>" target="_blank" rel="noopener" aria-label="LinkedIn – Ivo Kotek"><?= icon('linkedin') ?></a>
          <a href="<?= e(cfg('youtube')) ?>" target="_blank" rel="noopener" aria-label="YouTube – Soul Economy"><?= icon('youtube') ?></a>
          <a href="mailto:<?= e(cfg('email')) ?>" aria-label="E-mail"><?= icon('mail') ?></a>
        </div>
      </div>
      <nav class="se-foot-col" aria-label="Pro firmy">
        <h2>Pro firmy</h2>
        <ul>
          <li><a href="/pro-firmy">Témata školení</a></li>
          <li><a href="/metodika">Metodika</a></li>
          <li><a href="/reference">Reference</a></li>
          <li><a href="https://souleconomy.hirivo.online" target="_blank" rel="noopener">e-Learning</a></li>
        </ul>
      </nav>
      <nav class="se-foot-col" aria-label="Soul Economy">
        <h2>Soul Economy</h2>
        <ul>
          <li><a href="/pro-jednotlivce">Pro jednotlivce</a></li>
          <li><a href="/lektori">Lektoři</a></li>
          <li><a href="/ivo-kotek">Ivo Kotek</a></li>
          <li><a href="/blog">Blog</a></li>
        </ul>
      </nav>
      <div class="se-foot-col se-foot-contact">
        <h2>Kontakt</h2>
        <ul>
          <li><a href="mailto:<?= e(cfg('email')) ?>"><?= icon('mail', 'h-4 w-4') ?><?= e(cfg('email')) ?></a></li>
          <li><a href="tel:<?= e(cfg('phone')) ?>"><?= icon('phone', 'h-4 w-4') ?>+420 736 514 254</a></li>
        </ul>
        <a href="#kontakt" class="btn btn-primary se-foot-cta" data-cta="footer">Domluvit konzultaci</a>
      </div>
    </div>
    <div class="se-foot-bottom">
      <div class="se-foot-legal">
        <p><strong>Soul Economy s.r.o.</strong> · Na Výsluní 198, 251 66 Mirošovice · IČO 298 38 355</p>
        <p>Zapsaná v obchodním rejstříku u Městského soudu v Praze, sp. zn. C 453214 · Statutární orgán: Ivo Kotek</p>
        <p class="se-foot-links">© <?= date('Y') ?> Soul Economy · <a href="/ochrana-osobnich-udaju">Ochrana osobních údajů</a> · <button type="button" data-cookie-settings>Nastavení cookies</button></p>
      </div>
      <a class="se-foot-powered" href="https://cremg.eu/#platforms" target="_blank" rel="noopener" title="CREMG Platforms – digitální platformy CREMG Czech">
        <span>Powered by</span>
        <img src="/img/cremg-platforms.svg" alt="CREMG Platforms" width="226" height="28" loading="lazy">
      </a>
    </div>
  </div>
</footer>
