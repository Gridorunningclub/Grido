<?php
$newsletterLabel = $site->footerNewsletterLabel()->or('iscriviti alla newsletter')->html();
?>
<section class="page-layout page-layout--bg-white grid site-footer-section">
  <div class="layout-column col-span-6">
    <footer class="block-footer">
      <div class="footer-col-empty col-span-2" aria-hidden="true"></div>

      <div class="footer-col footer-col-3 col-span-1">
        <?php if ($site->footerCol3Top()->isNotEmpty()): ?>
          <div class="footer-text footer-text--top">
            <?= $site->footerCol3Top() ?>
          </div>
        <?php endif ?>

        <?php if ($site->footerCol3Bottom()->isNotEmpty()): ?>
          <div class="footer-text footer-text--bottom">
            <?= $site->footerCol3Bottom() ?>
          </div>
        <?php endif ?>
      </div>

      <div class="footer-col footer-col-4 col-span-1">
        <?php if ($site->footerCol4Bottom()->isNotEmpty()): ?>
          <div class="footer-text footer-text--bottom">
            <?= $site->footerCol4Bottom() ?>
          </div>
        <?php endif ?>
      </div>

      <div class="footer-col footer-col-56 col-span-2">
        <?php if ($site->footerNewsletterText()->isNotEmpty()): ?>
          <div class="footer-text footer-text--newsletter">
            <?= $site->footerNewsletterText() ?>
          </div>
        <?php endif ?>

        <button type="button" class="footer-newsletter-bar footer-newsletter-bar--link" data-newsletter-open aria-expanded="false">
          <span><?= $newsletterLabel ?></span>
          <span class="cta-arrow" aria-hidden="true"></span>
        </button>

        <div class="newsletter-drawer grid" data-newsletter-drawer aria-hidden="true">
          <form class="newsletter-bar col-span-2" data-newsletter-form novalidate>
            <input
              type="email"
              name="email"
              class="newsletter-bar-input"
              placeholder="inserisci la tua email"
              aria-label="Indirizzo email per la newsletter"
              required
              autocomplete="email"
              data-newsletter-input
            >
            <button type="submit" class="newsletter-bar-submit" aria-label="Invia iscrizione">invia</button>
            <button type="button" class="newsletter-bar-close" data-newsletter-close aria-label="Chiudi">&times;</button>
          </form>
        </div>
      </div>
    </footer>
  </div>
</section>
