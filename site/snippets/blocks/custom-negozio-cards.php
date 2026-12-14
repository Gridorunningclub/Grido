<?php
$products = collection('negozio');
$randomOrder = $block->randomOrder()->toBool();

if (!$randomOrder) {
  $products = $products->sortBy('num', 'asc', SORT_NUMERIC);
}

$limit = $block->limit()->isNotEmpty() ? (int) $block->limit()->value() : 0;
if ($limit > 0) {
  $products = $products->limit($limit);
}
?>
<div class="block-negozio-cards">
  <?php if ($products->isNotEmpty()): ?>
    <?php $isSingle = $products->count() === 1; ?>
    <div class="negozio-cards-grid<?= $isSingle ? ' negozio-cards-grid--single' : '' ?>">
      <?php foreach ($products as $product): ?>
        <?php
        $bgImage = $product->cardImage()->toFile() ?? $product->images()->first();
        ?>
        <a class="negozio-product-card col-span-2" href="<?= $product->url() ?>">
          <?php if ($bgImage): ?>
            <img class="negozio-product-card-bg" src="<?= $bgImage->url() ?>" alt="<?= $product->title()->html() ?>">
          <?php endif ?>

          <div class="negozio-product-card-content">
            <div class="negozio-product-card-bottom">
              <h3 class="negozio-product-title">
                <span class="corri-tag"><?= $product->title()->html() ?></span>
              </h3>

              <?php if ($product->price()->isNotEmpty()): ?>
                <p class="negozio-product-price">
                  <span class="corri-tag"><?= $product->price()->html() ?></span>
                </p>
              <?php endif ?>
            </div>
          </div>
        </a>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <p class="negozio-cards-empty">Nessun prodotto disponibile al momento.</p>
  <?php endif ?>
</div>
