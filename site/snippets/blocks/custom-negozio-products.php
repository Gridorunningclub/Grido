<?php
$products = collection('negozio');
$firstProduct = $products->first();
$bgImage = $block->backgroundImage()->toFile();
$topTitle = $block->topTitle();
$productTitle = $block->productTitle();
$hasText = $topTitle->isNotEmpty() || $productTitle->isNotEmpty();
$height = $block->cardHeight()->isNotEmpty() ? (int) $block->cardHeight()->value() : 520;
$altText = $productTitle->isNotEmpty()
  ? $productTitle->value()
  : ($topTitle->isNotEmpty()
    ? $topTitle->value()
    : ($bgImage ? $bgImage->alt()->or('Negozio')->value() : 'Negozio'));

$titlePosition = $block->titlePosition()->or('bottom-left')->value();

$buildTitleClasses = function (string $weight, string $color, string $bg, bool $uppercase, bool $showArrow): string {
  $classes = [
    'negozio-showcase-title',
    'negozio-showcase-title--' . $weight,
    'negozio-showcase-title--color-' . $color,
    'negozio-showcase-title--bg-' . $bg,
  ];
  if ($uppercase) {
    $classes[] = 'negozio-showcase-title--uppercase';
  }
  if ($showArrow) {
    $classes[] = 'negozio-showcase-title--has-arrow';
  }
  return implode(' ', $classes);
};

$topTitleSize = $block->topTitleSize()->isNotEmpty() ? (int) $block->topTitleSize()->value() : 24;
$topTitleShowArrow = $block->topTitleShowArrow()->toBool();
$topTitleClasses = $buildTitleClasses(
  $block->topTitleWeight()->or('medium')->value(),
  $block->topTitleColor()->or('black')->value(),
  $block->topTitleBg()->or('white')->value(),
  $block->topTitleUppercase()->isNotEmpty() ? $block->topTitleUppercase()->toBool() : true,
  $topTitleShowArrow
);

$titleSize = $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 24;
$titleShowArrow = $block->titleShowArrow()->toBool();
$titleClasses = $buildTitleClasses(
  $block->titleWeight()->or('medium')->value(),
  $block->titleColor()->or('black')->value(),
  $block->titleBg()->or('white')->value(),
  $block->titleUppercase()->isNotEmpty() ? $block->titleUppercase()->toBool() : true,
  $titleShowArrow
);

$overlayClasses = 'negozio-showcase-overlay grid negozio-showcase-overlay--' . $titlePosition;
$stackClasses = 'negozio-showcase-stack negozio-showcase-stack--pos-' . $titlePosition;

$renderOverlay = function () use (
  $hasText,
  $overlayClasses,
  $stackClasses,
  $topTitle,
  $topTitleClasses,
  $topTitleSize,
  $topTitleShowArrow,
  $productTitle,
  $titleClasses,
  $titleSize,
  $titleShowArrow
) {
  if (!$hasText) {
    return;
  }
  echo '<div class="' . esc($overlayClasses, 'attr') . '">';
  echo '<div class="' . esc($stackClasses, 'attr') . '">';
  if ($topTitle->isNotEmpty()) {
    echo '<span class="' . esc($topTitleClasses, 'attr') . '" style="font-size: ' . $topTitleSize . 'px;">';
    echo '<span>' . $topTitle->html() . '</span>';
    if ($topTitleShowArrow) {
      echo '<span class="cta-arrow" aria-hidden="true"></span>';
    }
    echo '</span>';
  }
  if ($productTitle->isNotEmpty()) {
    echo '<span class="' . esc($titleClasses, 'attr') . '" style="font-size: ' . $titleSize . 'px;">';
    echo '<span>' . $productTitle->html() . '</span>';
    if ($titleShowArrow) {
      echo '<span class="cta-arrow" aria-hidden="true"></span>';
    }
    echo '</span>';
  }
  echo '</div>';
  echo '</div>';
};
$showCard = $block->showCard()->isNotEmpty() ? $block->showCard()->toBool() : true;
$selectedProduct = $block->cardProduct()->toPage() ?? $firstProduct;

$renderCard = function () use ($showCard, $selectedProduct, $block) {
  if (!$showCard) {
    return;
  }

  $cardTitle = $block->cardTitle()->isNotEmpty()
    ? $block->cardTitle()->html()
    : ($selectedProduct ? $selectedProduct->title()->html() : '');
  $cardPrice = $block->cardPrice()->isNotEmpty()
    ? $block->cardPrice()->html()
    : ($selectedProduct && $selectedProduct->price()->isNotEmpty() ? $selectedProduct->price()->html() : '');
  $cardImage = $block->cardImage()->toFile()
    ?? ($selectedProduct ? ($selectedProduct->cardImage()->toFile() ?? $selectedProduct->images()->first()) : null);
  $cardHref = $selectedProduct ? $selectedProduct->url() : null;

  if ($cardTitle === '' && $cardPrice === '' && !$cardImage && !$selectedProduct) {
    return;
  }

  $tag = $cardHref ? 'a' : 'div';
  $hrefAttr = $cardHref ? ' href="' . esc($cardHref, 'attr') . '"' : '';
  $cardAlt = $block->cardTitle()->isNotEmpty()
    ? $block->cardTitle()->value()
    : ($selectedProduct ? $selectedProduct->title()->value() : 'Prodotto');

  echo '<div class="negozio-showcase-card-layer grid">';
  echo '<' . $tag . ' class="negozio-product-card"' . $hrefAttr . '>';
  if ($cardImage) {
    echo '<img class="negozio-product-card-bg" src="' . esc($cardImage->url(), 'attr') . '" alt="' . esc($cardAlt, 'attr') . '">';
  }
  echo '<div class="negozio-product-card-content">';
  echo '<div class="negozio-product-card-bottom">';
  if ($cardTitle !== '') {
    echo '<h3 class="negozio-product-title"><span class="corri-tag">' . $cardTitle . '</span></h3>';
  }
  if ($cardPrice !== '') {
    echo '<p class="negozio-product-price"><span class="corri-tag">' . $cardPrice . '</span></p>';
  }
  echo '</div>';
  echo '</div>';
  echo '</' . $tag . '>';
  echo '</div>';
};
?>
<div class="block-negozio-products">
  <div class="negozio-showcase" style="height: <?= $height ?>px;">
    <?php if ($bgImage): ?>
      <img
        class="negozio-showcase-bg"
        src="<?= $bgImage->url() ?>"
        alt="<?= esc($altText, 'attr') ?>"
      >
    <?php endif ?>
    <?php $renderCard() ?>
    <?php $renderOverlay() ?>
  </div>
</div>
