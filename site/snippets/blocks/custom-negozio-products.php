<?php
$products = collection('negozio');
$firstProduct = $products->first();
$bgImage = $block->backgroundImage()->toFile();
$productTitle = $block->productTitle();
$height = $block->cardHeight()->isNotEmpty() ? (int) $block->cardHeight()->value() : 520;
$altText = $productTitle->isNotEmpty()
  ? $productTitle->value()
  : ($bgImage ? $bgImage->alt()->or('Negozio')->value() : 'Negozio');
?>
<div class="block-negozio-products">
  <?php if ($firstProduct): ?>
    <a
      class="negozio-showcase"
      href="<?= $firstProduct->url() ?>"
      aria-label="<?= esc($altText, 'attr') ?>"
      style="height: <?= $height ?>px;"
    >
      <?php if ($bgImage): ?>
        <img
          class="negozio-showcase-bg"
          src="<?= $bgImage->url() ?>"
          alt="<?= esc($altText, 'attr') ?>"
        >
      <?php endif ?>
      <?php if ($productTitle->isNotEmpty()): ?>
        <div class="negozio-showcase-overlay grid">
          <span class="negozio-showcase-title"><?= $productTitle->html() ?></span>
        </div>
      <?php endif ?>
    </a>
  <?php else: ?>
    <div class="negozio-showcase" style="height: <?= $height ?>px;">
      <?php if ($bgImage): ?>
        <img
          class="negozio-showcase-bg"
          src="<?= $bgImage->url() ?>"
          alt="<?= esc($altText, 'attr') ?>"
        >
      <?php endif ?>
      <?php if ($productTitle->isNotEmpty()): ?>
        <div class="negozio-showcase-overlay grid">
          <span class="negozio-showcase-title"><?= $productTitle->html() ?></span>
        </div>
      <?php endif ?>
    </div>
  <?php endif ?>
</div>
