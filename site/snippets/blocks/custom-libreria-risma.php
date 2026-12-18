<?php
$books = collection('libreria-risma');
$limit = $block->limit()->isNotEmpty() ? (int) $block->limit()->value() : 0;
if ($limit > 0) {
  $books = $books->limit($limit);
}

$showTitles = $block->showTitles()->isEmpty() ? true : $block->showTitles()->toBool();

$titleWeight = $block->titleWeight()->or('medium')->value();
$titleSize = $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 24;
$titleColor = $block->titleColor()->or('black')->value();
$titleBg = $block->titleBg()->or('none')->value();
$titleUppercase = $block->titleUppercase()->toBool();

$titleClasses = [
  'double-text-item',
  'double-text-item--' . $titleWeight,
  'double-text-item--color-' . $titleColor,
  'double-text-item--bg-' . $titleBg,
];
if ($titleSize >= 32) {
  $titleClasses[] = 'double-text-item--large';
}
if ($titleUppercase) {
  $titleClasses[] = 'double-text-item--uppercase';
}
$titleClassAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $titleClasses));

$priceWeight = $block->priceWeight()->or('regular')->value();
$priceSize = $block->priceSize()->isNotEmpty() ? (int) $block->priceSize()->value() : 16;
$priceColor = $block->priceColor()->or('black')->value();
$priceBg = $block->priceBg()->or('none')->value();
$priceUppercase = $block->priceUppercase()->isEmpty() ? true : $block->priceUppercase()->toBool();

$priceClasses = [
  'double-text-item',
  'double-text-item--' . $priceWeight,
  'double-text-item--color-' . $priceColor,
  'double-text-item--bg-' . $priceBg,
];
if ($priceSize >= 32) {
  $priceClasses[] = 'double-text-item--large';
}
if ($priceUppercase) {
  $priceClasses[] = 'double-text-item--uppercase';
}
$priceClassAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $priceClasses));
?>
<div class="block-libreria-risma">
  <?php if ($books->isNotEmpty()): ?>
    <div class="libreria-risma-grid">
      <?php foreach ($books as $book): ?>
        <?php
        $cover = $book->cardImage()->toFile() ?? $book->images()->first();
        $bookTitle = $book->title();
        $bookPrice = $book->price();
        $bookExternalUrl = trim($book->externalUrl()->value() ?? '');
        $bookHasPage = $book->layout()->toLayouts()->isNotEmpty();
        $bookUrl = $bookExternalUrl !== '' ? $bookExternalUrl : ($bookHasPage ? $book->url() : '');
        $isExternal = $bookExternalUrl !== '';
        ?>
        <article class="libreria-book-card">
          <?php if ($bookUrl !== ''): ?>
            <a class="libreria-book-link" href="<?= esc($bookUrl, 'attr') ?>"<?= $isExternal ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
          <?php endif ?>
          <div class="libreria-book-cover">
            <?php if ($cover): ?>
              <img src="<?= $cover->url() ?>" alt="<?= $bookTitle->html() ?>">
            <?php endif ?>
          </div>
          <?php if ($showTitles && ($bookTitle->isNotEmpty() || $bookPrice->isNotEmpty())): ?>
            <div class="block-double-text libreria-book-meta">
              <?php if ($bookTitle->isNotEmpty()): ?>
                <div class="<?= $titleClassAttr ?>" style="font-size: <?= $titleSize ?>px;">
                  <p><?= $bookTitle->html() ?></p>
                </div>
              <?php endif ?>
              <?php if ($bookPrice->isNotEmpty()): ?>
                <div class="<?= $priceClassAttr ?>" style="font-size: <?= $priceSize ?>px;">
                  <p><?= $bookPrice->html() ?></p>
                </div>
              <?php endif ?>
            </div>
          <?php endif ?>
          <?php if (!empty($bookUrl)): ?>
            </a>
          <?php endif ?>
        </article>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <p class="libreria-risma-empty">Nessun libro disponibile nell'archivio al momento.</p>
  <?php endif ?>
</div>
