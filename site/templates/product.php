<?php
$cardImage = $page->cardImage()->toFile();
$shopPage = $site->find('negozio');

if (!$cardImage && $shopPage && $shopPage->layout()->isNotEmpty()) {
  foreach ($shopPage->layout()->toLayouts() as $layout) {
    foreach ($layout->columns() as $column) {
      foreach ($column->blocks() as $block) {
        if ($block->type() === 'custom-negozio-products') {
          $linked = $block->cardProduct()->toPage();
          if ($linked && $linked->id() === $page->id()) {
            $cardImage = $block->cardImage()->toFile() ?? $block->backgroundImage()->toFile();
            break 3;
          }
        }
      }
    }
  }
}
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page->title()->html() ?> | <?= $site->title()->html() ?></title>
  <?= css(['assets/css/tokens.css', 'assets/css/grid.css', 'assets/css/style.css']) ?>
  <?= js('assets/js/logo-footer.js', ['defer' => true]) ?>
  <?= js('assets/js/newsletter-modal.js', ['defer' => true]) ?>
</head>
<body>
  <?php snippet('header', ['hasHero' => false]) ?>

  <main class="site-main">
    <section class="page-layout page-layout--bg-white grid product-detail">
      <div class="layout-column col-span-2 col-start-3 product-detail-media-col">
        <div class="product-detail-media">
          <?php if ($cardImage): ?>
            <img src="<?= $cardImage->url() ?>" alt="<?= $page->title()->html() ?>">
          <?php endif ?>
        </div>
      </div>

      <div class="layout-column col-span-2 col-start-5 product-detail-info">
        <h1 class="product-detail-title"><?= $page->title()->html() ?></h1>

        <?php if ($page->price()->isNotEmpty()): ?>
          <p class="product-detail-price"><?= $page->price()->html() ?></p>
        <?php endif ?>

        <dl class="product-detail-meta">
          <?php if ($page->size()->isNotEmpty()): ?>
            <div class="product-detail-meta-row">
              <dt>Taglia</dt>
              <dd><?= $page->size()->html() ?></dd>
            </div>
          <?php endif ?>

          <?php if ($page->quantity()->isNotEmpty()): ?>
            <div class="product-detail-meta-row">
              <dt>Quantità</dt>
              <dd><?= $page->quantity()->html() ?></dd>
            </div>
          <?php endif ?>
        </dl>

        <?php if ($page->details()->isNotEmpty()): ?>
          <div class="product-detail-section">
            <h2 class="product-detail-label">Dettagli</h2>
            <div class="product-detail-copy"><?= $page->details() ?></div>
          </div>
        <?php endif ?>

        <?php if ($page->description()->isNotEmpty()): ?>
          <div class="product-detail-section">
            <h2 class="product-detail-label">Descrizione</h2>
            <div class="product-detail-copy"><?= $page->description() ?></div>
          </div>
        <?php endif ?>

        <?php if ($shopPage): ?>
          <a class="product-detail-back" href="<?= $shopPage->url() ?>">&larr; Torna al negozio</a>
        <?php endif ?>
      </div>
    </section>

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
