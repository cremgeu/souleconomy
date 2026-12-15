<div id="cookie-modal" hidden role="dialog" aria-modal="true" aria-label="Podrobné nastavení cookies" class="fixed inset-0 z-[210] flex items-center justify-center bg-background/70 px-4 backdrop-blur-sm">
  <div class="w-full max-w-lg rounded-2xl border border-white/15 bg-card shadow-2xl">
    <div class="flex items-center justify-between border-b border-white/10 px-6 py-5">
      <h3 class="font-display text-xl font-medium text-foreground">Nastavení cookies</h3>
      <button type="button" data-cookie="close" aria-label="Zavřít nastavení" class="rounded-md p-1 text-foreground/70 transition-colors hover:bg-white/5 hover:text-foreground">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
      </button>
    </div>
    <div class="space-y-5 px-6 py-6">
      <label class="se-toggle"><span><strong>Nezbytné cookies</strong><small>Zajišťují základní funkce webu a bezpečnost. Bez nich web nefunguje správně.</small></span><input type="checkbox" checked disabled><i></i></label>
      <div class="hairline"></div>
      <label class="se-toggle"><span><strong>Analytické cookies</strong><small>Anonymizovaným měřením návštěvnosti nám pomáhají porozumět, jak web používáte, abychom ho mohli dále vylepšovat.</small></span><input type="checkbox" name="analytics"><i></i></label>
      <div class="hairline"></div>
      <label class="se-toggle"><span><strong>Marketingové cookies</strong><small>Umožňují měřit efektivitu reklamních kampaní a zobrazovat vám relevantnější obsah.</small></span><input type="checkbox" name="marketing"><i></i></label>
    </div>
    <div class="flex flex-col gap-3 border-t border-white/10 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
      <a href="/ochrana-osobnich-udaju" class="text-sm text-primary underline decoration-primary/40 underline-offset-2 hover:decoration-primary">Zásady ochrany osobních údajů</a>
      <button type="button" data-cookie="save" class="btn btn-primary rounded-md px-5 py-2 text-sm font-medium">Uložit nastavení</button>
    </div>
  </div>
</div>
