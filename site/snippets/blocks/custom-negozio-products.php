<?php
$products = collection('negozio');
$firstProduct = $products->first();
$bgImage = $block->backgroundImage()->toFile();
$height = $block->cardHeight()->isNotEmpty() ? (int) $block->cardHeight()->value() : 520;
?>
<div class="block-negozio-products">
  <?php if ($firstProduct): ?>
    <a
      class="negozio-showcase"
      href="<?= $firstProduct->url() ?>"
      aria-label="<?= $firstProduct->title()->html() ?>"
      style="height: <?= $height ?>px;"
    >
      <?php if ($bgImage): ?>
        <img
          class="negozio-showcase-bg"
          src="<?= $bgImage->url() ?>"
          alt="<?= esc($bgImage->alt()->or($firstProduct->title())->value(), 'attr') ?>"
        >
      <?php endif ?>
    </a>
  <?php else: ?>
    <div class="negozio-showcase" style="height: <?= $height ?>px;">
      <?php if ($bgImage): ?>
        <img
          class="negozio-showcase-bg"
          src="<?= $bgImage->url() ?>"
          alt="<?= esc($bgImage->alt()->or('Negozio')->value(), 'attr') ?>"
        >
      <?php endif ?>
    </div>
  <?php endif ?>
</div>
