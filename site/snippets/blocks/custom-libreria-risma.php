<?php
$books = collection('libreria-risma');
$limit = $block->limit()->isNotEmpty() ? (int) $block->limit()->value() : 0;
if ($limit > 0) {
  $books = $books->limit($limit);
}

$showTitles = $block->showTitles()->isEmpty() ? true : $block->showTitles()->toBool();
$titleWeight = $block->titleWeight()->or('medium')->value();
$titleSize = $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 16;
$titleColor = $block->titleColor()->or('black')->value();
$titleUppercase = $block->titleUppercase()->toBool();

$titleClasses = [
  'libreria-book-title',
  'libreria-book-title--' . $titleWeight,
  'libreria-book-title--color-' . $titleColor,
];
if ($titleUppercase) {
  $titleClasses[] = 'libreria-book-title--uppercase';
}
$titleClassAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $titleClasses));
?>
<div class="block-libreria-risma">
  <?php if ($books->isNotEmpty()): ?>
    <div class="libreria-risma-grid">
      <?php foreach ($books as $book): ?>
        <?php
        $cover = $book->image()->toFile();
        $bookTitle = $book->title();
        $bookUrl = $book->url()->value();
        ?>
        <article class="libreria-book-card">
          <?php if (!empty($bookUrl)): ?>
            <a class="libreria-book-link" href="<?= esc($bookUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">
          <?php endif ?>
          <div class="libreria-book-cover">
            <?php if ($cover): ?>
              <img src="<?= $cover->url() ?>" alt="<?= $bookTitle->html() ?>">
            <?php endif ?>
          </div>
          <?php if ($showTitles && $bookTitle->isNotEmpty()): ?>
            <p class="<?= $titleClassAttr ?>" style="font-size: <?= $titleSize ?>px;"><?= $bookTitle->html() ?></p>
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
