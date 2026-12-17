<?php
$cardImage = $page->cardImage()->toFile();
$galleryImages = $page->galleryImages()->toFiles();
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

if (!$cardImage && $galleryImages->isNotEmpty()) {
  $cardImage = $galleryImages->first();
}

$collectionLabel = $page->collectionLabel()->or('Grido collection')->value();
$productTitle = $page->productTitle()->or($page->title())->value();
$sizesLabel = $page->sizesLabel()->or('Taglie')->value();
$rawSizes = $page->size()->or('S, M, L')->value();
$sizes = array_values(array_filter(array_map('trim', explode(',', $rawSizes))));
if (empty($sizes)) {
  $sizes = ['S', 'M', 'L'];
}
$quantityLabel = $page->quantityLabel()->or('Quantità')->value();
$maxQuantity = $page->quantity()->isNotEmpty() ? max(0, (int) $page->quantity()->value()) : 1;
$buyLabel = $page->buyLabel()->or('ACQUISTA')->value();
$buyUrl = $page->buyUrl()->value();

$weightMap = ['regular' => 400, 'medium' => 500, 'bold' => 700];
$fontStyle = function ($sizeField, int $defaultSize, $weightField, string $defaultWeight) use ($weightMap): string {
  $size = $sizeField->isNotEmpty() ? (int) $sizeField->value() : $defaultSize;
  $weightKey = $weightField->isNotEmpty() ? $weightField->value() : $defaultWeight;
  $wght = $weightMap[$weightKey] ?? $weightMap[$defaultWeight];
  return "font-size: {$size}px; font-weight: {$wght}; font-variation-settings: 'wght' {$wght}, 'slnt' 0;";
};

$collectionStyle = $fontStyle($page->collectionSize(), 40, $page->collectionWeight(), 'medium');
$titleStyle = $fontStyle($page->titleSize(), 24, $page->titleWeight(), 'medium');
$priceStyle = $fontStyle($page->priceSize(), 24, $page->priceWeight(), 'medium');
$sizesLabelStyle = $fontStyle($page->sizesLabelSize(), 24, $page->sizesLabelWeight(), 'medium');
$sizeCircleStyle = $fontStyle($page->sizeCircleFontSize(), 16, $page->sizeCircleFontWeight(), 'medium');
$quantityLabelStyle = $fontStyle($page->quantityLabelSize(), 24, $page->quantityLabelWeight(), 'medium');
$quantityValueStyle = $fontStyle($page->quantityValueSize(), 20, $page->quantityValueWeight(), 'medium');
$detailsLabelStyle = $fontStyle($page->detailsLabelSize(), 24, $page->detailsLabelWeight(), 'medium');
$detailsTextStyle = $fontStyle($page->detailsTextSize(), 16, $page->detailsTextWeight(), 'regular');
$descriptionLabelStyle = $fontStyle($page->descriptionLabelSize(), 24, $page->descriptionLabelWeight(), 'medium');
$descriptionTextStyle = $fontStyle($page->descriptionTextSize(), 16, $page->descriptionTextWeight(), 'regular');
$buyStyle = $fontStyle($page->buySize(), 20, $page->buyWeight(), 'bold');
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
</head>
<body>
  <?php snippet('header', [
    'hasHero' => false,
    'backLink' => $shopPage ? ['url' => $shopPage->url(), 'label' => 'Torna al negozio'] : null,
  ]) ?>

  <main class="site-main">
    <section class="page-layout page-layout--bg-white grid product-detail">
      <div class="layout-column col-span-2 col-start-1 product-detail-left">
        <p class="product-detail-collection" style="<?= $collectionStyle ?>"><?= html($collectionLabel) ?></p>
        <h1 class="product-detail-title" style="<?= $titleStyle ?>"><?= html($productTitle) ?></h1>

        <?php if ($page->price()->isNotEmpty()): ?>
          <p class="product-detail-price" style="<?= $priceStyle ?>"><?= $page->price()->html() ?></p>
        <?php endif ?>

        <div class="product-detail-thumbs" aria-label="Galleria immagini prodotto">
          <?php if ($galleryImages->isNotEmpty()): ?>
            <?php foreach ($galleryImages as $thumb): ?>
              <button
                type="button"
                class="product-detail-thumb"
                data-product-thumb
                data-src="<?= esc($thumb->url(), 'attr') ?>"
                aria-label="<?= html($productTitle) ?>"
              >
                <img src="<?= $thumb->url() ?>" alt="<?= html($productTitle) ?>">
              </button>
            <?php endforeach ?>
          <?php else: ?>
            <div class="product-detail-thumb product-detail-thumb--placeholder" aria-hidden="true"></div>
            <div class="product-detail-thumb product-detail-thumb--placeholder" aria-hidden="true"></div>
            <div class="product-detail-thumb product-detail-thumb--placeholder" aria-hidden="true"></div>
          <?php endif ?>
        </div>
      </div>

      <div class="layout-column col-span-2 col-start-3 product-detail-media-col">
        <div class="product-detail-media">
          <?php if ($cardImage): ?>
            <img
              src="<?= $cardImage->url() ?>"
              alt="<?= html($productTitle) ?>"
              data-product-main-image
            >
          <?php endif ?>
        </div>
      </div>

      <div class="layout-column col-span-2 col-start-5 product-detail-info">
        <div class="product-detail-sizes-block">
          <p class="product-detail-sizes-label" style="<?= $sizesLabelStyle ?>"><?= html($sizesLabel) ?></p>
          <div class="product-detail-sizes" role="radiogroup" aria-label="<?= html($sizesLabel) ?>">
            <?php foreach ($sizes as $index => $sizeOption): ?>
              <button
                type="button"
                class="product-size-circle<?= $index === 0 ? ' is-selected' : '' ?>"
                style="<?= $sizeCircleStyle ?>"
                data-product-size
                aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
              ><?= html($sizeOption) ?></button>
            <?php endforeach ?>
          </div>
        </div>

        <div class="product-detail-quantity-block" data-product-quantity data-max="<?= $maxQuantity ?>">
          <p class="product-detail-quantity-label" style="<?= $quantityLabelStyle ?>"><?= html($quantityLabel) ?></p>
          <div class="product-detail-quantity-control">
            <button type="button" class="product-qty-btn" style="<?= $quantityValueStyle ?>" data-qty-dec aria-label="Diminuisci quantità">&minus;</button>
            <span class="product-qty-value" style="<?= $quantityValueStyle ?>" data-qty-value><?= $maxQuantity > 0 ? 1 : 0 ?></span>
            <button type="button" class="product-qty-btn" style="<?= $quantityValueStyle ?>" data-qty-inc aria-label="Aumenta quantità">+</button>
          </div>
        </div>

        <?php if ($page->details()->isNotEmpty()): ?>
          <div class="product-detail-section product-detail-section--details">
            <h2 class="product-detail-label" style="<?= $detailsLabelStyle ?>">Dettagli</h2>
            <div class="product-detail-copy" style="<?= $detailsTextStyle ?>"><?= $page->details() ?></div>
          </div>
        <?php endif ?>

        <?php if ($page->description()->isNotEmpty()): ?>
          <div class="product-detail-section product-detail-section--description">
            <h2 class="product-detail-label" style="<?= $descriptionLabelStyle ?>">Descrizione</h2>
            <div class="product-detail-copy" style="<?= $descriptionTextStyle ?>"><?= $page->description() ?></div>
          </div>
        <?php endif ?>
      </div>

      <?php if (!empty($buyUrl)): ?>
        <a
          class="block-text block-text--bold block-text--box block-text--box-green-black block-text--has-arrow block-text--link product-detail-buy"
          href="<?= esc($buyUrl, 'attr') ?>"
          style="<?= $buyStyle ?>"
        >
          <span class="block-text-content"><?= html($buyLabel) ?></span>
          <span class="cta-arrow" aria-hidden="true"></span>
        </a>
      <?php else: ?>
        <button
          type="button"
          class="block-text block-text--bold block-text--box block-text--box-green-black block-text--has-arrow block-text--link product-detail-buy"
          style="<?= $buyStyle ?>"
        >
          <span class="block-text-content"><?= html($buyLabel) ?></span>
          <span class="cta-arrow" aria-hidden="true"></span>
        </button>
      <?php endif ?>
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
