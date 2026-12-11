<?php
$products = collection('negozio');
$limit = $block->limit()->isNotEmpty() ? (int) $block->limit()->value() : 3;
if ($limit > 0) {
  $products = $products->limit($limit);
}

$bgImage = $block->backgroundImage()->toFile();
$cardHeight = $block->cardHeight()->isNotEmpty() ? (int) $block->cardHeight()->value() : 520;
?>
<div class="block-negozio-products">
  <div class="negozio-showcase">
    <?php if ($bgImage): ?>
      <img
        class="negozio-showcase-bg"
        src="<?= $bgImage->url() ?>"
        alt="<?= esc($bgImage->alt()->or('Negozio')->value(), 'attr') ?>"
      >
    <?php endif ?>

    <div class="negozio-cards-grid grid">
      <?php if ($products->isNotEmpty()): ?>
        <?php foreach ($products as $product): ?>
          <?php $cardImage = $product->cardImage()->toFile(); ?>
          <a
            class="negozio-card col-span-2"
            href="<?= $product->url() ?>"
            aria-label="<?= $product->title()->html() ?>"
            style="height: <?= $cardHeight ?>px;"
          >
            <?php if ($cardImage): ?>
              <img
                class="negozio-card-img"
                src="<?= $cardImage->url() ?>"
                alt="<?= $product->title()->html() ?>"
              >
            <?php endif ?>
          </a>
        <?php endforeach ?>
      <?php else: ?>
        <?php for ($i = 0; $i < $limit; $i++): ?>
          <div class="negozio-card negozio-card--placeholder col-span-2" style="height: <?= $cardHeight ?>px;" aria-hidden="true"></div>
        <?php endfor ?>
      <?php endif ?>
    </div>
  </div>
</div>
