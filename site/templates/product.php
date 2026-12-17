<?php
$shopPage = $site->find('negozio');
$productTitle = $page->productTitle()->or($page->title())->value();
$layouts = $page->layout()->toLayouts();
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html($productTitle) ?> | <?= $site->title()->html() ?></title>
  <?= css(['assets/css/tokens.css', 'assets/css/grid.css', 'assets/css/style.css']) ?>
  <?= js('assets/js/logo-footer.js', ['defer' => true]) ?>
  <?= js('assets/js/newsletter-modal.js', ['defer' => true]) ?>
  <?= js('assets/js/product-detail.js', ['defer' => true]) ?>
  <?= js('assets/js/mobile.js', ['defer' => true]) ?>
</head>
<body class="is-product-page">
  <?php snippet('header', [
    'hasHero' => false,
    'backLink' => $shopPage ? ['url' => $shopPage->url(), 'label' => 'Torna al negozio'] : null,
  ]) ?>

  <main class="site-main">
    <?php if ($layouts->isNotEmpty()): ?>
      <?php snippet('layouts', ['layouts' => $layouts]) ?>
    <?php else: ?>
      <section class="page-layout page-layout--bg-white grid product-detail">
        <div class="layout-column col-span-6">
          <?php snippet('blocks/custom-product-purchase', ['block' => null, 'page' => $page]) ?>
        </div>
      </section>
    <?php endif ?>

    <?php snippet('footer') ?>
  </main>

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
</body>
</html>
