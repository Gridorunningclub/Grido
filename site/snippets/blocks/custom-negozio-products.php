<?php
$products = collection('negozio');
$firstProduct = $products->first();
$bgImage = $block->backgroundImage()->toFile();
$productTitle = $block->productTitle();
$height = $block->cardHeight()->isNotEmpty() ? (int) $block->cardHeight()->value() : 520;
$altText = $productTitle->isNotEmpty()
  ? $productTitle->value()
  : ($bgImage ? $bgImage->alt()->or('Negozio')->value() : 'Negozio');

$titleWeight = $block->titleWeight()->or('medium')->value();
$titleSize = $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 24;
$titlePosition = $block->titlePosition()->or('bottom-left')->value();
$titleColor = $block->titleColor()->or('black')->value();
$titleBg = $block->titleBg()->or('white')->value();
$titleUppercase = $block->titleUppercase()->isNotEmpty() ? $block->titleUppercase()->toBool() : true;
$titleShowArrow = $block->titleShowArrow()->toBool();

$overlayClasses = [
  'negozio-showcase-overlay',
  'grid',
  'negozio-showcase-overlay--' . $titlePosition,
];

$titleClasses = [
  'negozio-showcase-title',
  'negozio-showcase-title--' . $titleWeight,
  'negozio-showcase-title--color-' . $titleColor,
  'negozio-showcase-title--bg-' . $titleBg,
  'negozio-showcase-title--pos-' . $titlePosition,
];
if ($titleUppercase) {
  $titleClasses[] = 'negozio-showcase-title--uppercase';
}
if ($titleShowArrow) {
  $titleClasses[] = 'negozio-showcase-title--has-arrow';
}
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
        <div class="<?= esc(implode(' ', $overlayClasses), 'attr') ?>">
          <span class="<?= esc(implode(' ', $titleClasses), 'attr') ?>" style="font-size: <?= $titleSize ?>px;">
            <span><?= $productTitle->html() ?></span>
            <?php if ($titleShowArrow): ?>
              <span class="cta-arrow" aria-hidden="true"></span>
            <?php endif ?>
          </span>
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
        <div class="<?= esc(implode(' ', $overlayClasses), 'attr') ?>">
          <span class="<?= esc(implode(' ', $titleClasses), 'attr') ?>" style="font-size: <?= $titleSize ?>px;">
            <span><?= $productTitle->html() ?></span>
            <?php if ($titleShowArrow): ?>
              <span class="cta-arrow" aria-hidden="true"></span>
            <?php endif ?>
          </span>
        </div>
      <?php endif ?>
    </div>
  <?php endif ?>
</div>
