<?php
$targetProduct = (isset($block) && $block && $block->productPage()->toPage())
  ? $block->productPage()->toPage()
  : $page;

$cardImage = $targetProduct->cardImage()->toFile();
$galleryImages = $targetProduct->galleryImages()->toFiles();
$shopPage = $site->find('negozio');

if (!$cardImage && $shopPage && $shopPage->layout()->isNotEmpty()) {
  foreach ($shopPage->layout()->toLayouts() as $layout) {
    foreach ($layout->columns() as $column) {
      foreach ($column->blocks() as $shopBlock) {
        if ($shopBlock->type() === 'custom-negozio-products') {
          $linked = $shopBlock->cardProduct()->toPage();
          if ($linked && $linked->id() === $targetProduct->id()) {
            $cardImage = $shopBlock->cardImage()->toFile() ?? $shopBlock->backgroundImage()->toFile();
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

$collectionLabel = $targetProduct->collectionLabel()->or('Grido collection')->value();
$productTitle = $targetProduct->productTitle()->or($targetProduct->title())->value();
$sizesLabel = $targetProduct->sizesLabel()->or('Taglie')->value();
$rawSizes = $targetProduct->size()->or('S, M, L')->value();
$sizes = array_values(array_filter(array_map('trim', explode(',', $rawSizes))));
if (empty($sizes)) {
  $sizes = ['S', 'M', 'L'];
}
$quantityLabel = $targetProduct->quantityLabel()->or('Quantità')->value();
$maxQuantity = $targetProduct->quantity()->isNotEmpty() ? max(0, (int) $targetProduct->quantity()->value()) : 1;
$buyLabel = $targetProduct->buyLabel()->or('ACQUISTA')->value();
$buyUrl = $targetProduct->buyUrl()->value();

$weightMap = ['regular' => 400, 'medium' => 500, 'bold' => 700];
$fontStyle = function ($sizeField, int $defaultSize, $weightField, string $defaultWeight) use ($weightMap): string {
  $size = $sizeField->isNotEmpty() ? (int) $sizeField->value() : $defaultSize;
  $weightKey = $weightField->isNotEmpty() ? $weightField->value() : $defaultWeight;
  $wght = $weightMap[$weightKey] ?? $weightMap[$defaultWeight];
  return "font-size: {$size}px; font-weight: {$wght}; font-variation-settings: 'wght' {$wght}, 'slnt' 0;";
};

$collectionStyle = $fontStyle($targetProduct->collectionSize(), 40, $targetProduct->collectionWeight(), 'medium');
$titleStyle = $fontStyle($targetProduct->titleSize(), 24, $targetProduct->titleWeight(), 'medium');
$priceStyle = $fontStyle($targetProduct->priceSize(), 24, $targetProduct->priceWeight(), 'medium');
$sizesLabelStyle = $fontStyle($targetProduct->sizesLabelSize(), 24, $targetProduct->sizesLabelWeight(), 'medium');
$sizeCircleStyle = $fontStyle($targetProduct->sizeCircleFontSize(), 16, $targetProduct->sizeCircleFontWeight(), 'medium');
$quantityLabelStyle = $fontStyle($targetProduct->quantityLabelSize(), 24, $targetProduct->quantityLabelWeight(), 'medium');
$quantityValueStyle = $fontStyle($targetProduct->quantityValueSize(), 20, $targetProduct->quantityValueWeight(), 'medium');
$detailsLabelStyle = $fontStyle($targetProduct->detailsLabelSize(), 24, $targetProduct->detailsLabelWeight(), 'medium');
$detailsTextStyle = $fontStyle($targetProduct->detailsTextSize(), 16, $targetProduct->detailsTextWeight(), 'regular');
$descriptionLabelStyle = $fontStyle($targetProduct->descriptionLabelSize(), 24, $targetProduct->descriptionLabelWeight(), 'medium');
$descriptionTextStyle = $fontStyle($targetProduct->descriptionTextSize(), 16, $targetProduct->descriptionTextWeight(), 'regular');
$buyStyle = $fontStyle($targetProduct->buySize(), 20, $targetProduct->buyWeight(), 'bold');
?>
<div class="product-detail-block">
  <div class="layout-column col-span-2 col-start-1 product-detail-left">
    <p class="product-detail-collection" style="<?= $collectionStyle ?>"><?= html($collectionLabel) ?></p>
    <h1 class="product-detail-title" style="<?= $titleStyle ?>"><?= html($productTitle) ?></h1>

    <?php if ($targetProduct->price()->isNotEmpty()): ?>
      <p class="product-detail-price" style="<?= $priceStyle ?>"><?= $targetProduct->price()->html() ?></p>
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

    <?php if ($targetProduct->details()->isNotEmpty()): ?>
      <div class="product-detail-section product-detail-section--details">
        <h2 class="product-detail-label" style="<?= $detailsLabelStyle ?>">Dettagli</h2>
        <div class="product-detail-copy" style="<?= $detailsTextStyle ?>"><?= $targetProduct->details() ?></div>
      </div>
    <?php endif ?>

    <?php if ($targetProduct->description()->isNotEmpty()): ?>
      <div class="product-detail-section product-detail-section--description">
        <h2 class="product-detail-label" style="<?= $descriptionLabelStyle ?>">Descrizione</h2>
        <div class="product-detail-copy" style="<?= $descriptionTextStyle ?>"><?= $targetProduct->description() ?></div>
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
</div>
