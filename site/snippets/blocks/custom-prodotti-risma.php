<?php
$products = collection('prodotti-risma');
$limit = $block->limit()->isNotEmpty() ? (int) $block->limit()->value() : 0;
if ($limit > 0) {
  $products = $products->limit($limit);
}

$priceWeight = $block->priceWeight()->or('medium')->value();
$priceSize = $block->priceSize()->isNotEmpty() ? (int) $block->priceSize()->value() : 20;
$priceColor = $block->priceColor()->or('black')->value();
$priceUppercase = $block->priceUppercase()->toBool();

$priceClasses = [
  'risma-product-price',
  'risma-product-text--' . $priceWeight,
  'risma-product-text--color-' . $priceColor,
];
if ($priceUppercase) {
  $priceClasses[] = 'risma-product-text--uppercase';
}
$priceClassAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $priceClasses));

$titleWeight = $block->titleWeight()->or('medium')->value();
$titleSize = $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 24;
$titleColor = $block->titleColor()->or('black')->value();
$titleUppercase = $block->titleUppercase()->toBool();

$titleClasses = [
  'risma-product-title',
  'risma-product-text--' . $titleWeight,
  'risma-product-text--color-' . $titleColor,
];
if ($titleUppercase) {
  $titleClasses[] = 'risma-product-text--uppercase';
}
$titleClassAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $titleClasses));
?>
<div class="block-prodotti-risma">
  <?php if ($products->isNotEmpty()): ?>
    <div class="prodotti-risma-grid">
      <?php foreach ($products as $product): ?>
        <?php
        $image = $product->cardImage()->toFile() ?? $product->images()->first();
        $productPrice = $product->price();
        $productTitle = $product->title();
        $productExternalUrl = trim($product->externalUrl()->value() ?? '');
        $productHasPage = $product->layout()->toLayouts()->isNotEmpty();
        $productUrl = $productExternalUrl !== '' ? $productExternalUrl : ($productHasPage ? $product->url() : '');
        $isExternal = $productExternalUrl !== '';
        ?>
        <article class="risma-product-card">
          <?php if ($productUrl !== ''): ?>
            <a class="risma-product-link" href="<?= esc($productUrl, 'attr') ?>"<?= $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
          <?php endif ?>
          <div class="risma-product-media">
            <?php if ($image): ?>
              <img src="<?= $image->url() ?>" alt="<?= $productTitle->html() ?>">
            <?php endif ?>
          </div>
          <?php if ($productTitle->isNotEmpty()): ?>
            <p class="<?= $titleClassAttr ?>" style="font-size: <?= $titleSize ?>px;"><?= $productTitle->html() ?></p>
          <?php endif ?>
          <?php if ($productPrice->isNotEmpty()): ?>
            <p class="<?= $priceClassAttr ?>" style="font-size: <?= $priceSize ?>px;"><?= $productPrice->html() ?></p>
          <?php endif ?>
          <?php if (!empty($productUrl)): ?>
            </a>
          <?php endif ?>
        </article>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <p class="prodotti-risma-empty">Nessun prodotto Risma disponibile al momento.</p>
  <?php endif ?>
</div>
