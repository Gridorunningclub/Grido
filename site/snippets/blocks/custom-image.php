<?php if ($image = $block->image()->toFile()): ?>
  <?php
  $alt = $block->alt()->or($image->alt())->or($image->filename())->value();
  $ratio = $block->ratio()->value();
  $height = $block->height()->isNotEmpty() ? (int) $block->height()->value() : 0;

  $styles = [];
  if ($height > 0) {
    $styles[] = 'height: ' . $height . 'px';
  } elseif ($ratio) {
    $styles[] = 'aspect-ratio: ' . esc($ratio, 'attr');
  }
  $cropPosition = $block->cropPosition()->or('center')->value();
  $cropPositions = [
    'top'         => 'center top',
    'center-high' => '50% 35%',
    'center-low'  => '50% 65%',
    'bottom'      => 'center bottom',
  ];
  if (isset($cropPositions[$cropPosition])) {
    $styles[] = 'object-position: ' . $cropPositions[$cropPosition];
  }
  $imgStyle = !empty($styles) ? ' style="' . implode('; ', $styles) . ';"' : '';
  $bottomBar = $block->bottomBar()->or('none')->value();
  $fit = $block->fit()->or('cover')->value();
  ?>
  <figure class="block-image<?= $fit === 'contain' ? ' block-image--contain' : '' ?>">
    <div class="block-image-frame">
      <img src="<?= $image->url() ?>" alt="<?= esc($alt, 'attr') ?>"<?= $imgStyle ?>>
      <?php if ($bottomBar !== 'none'): ?>
        <div class="image-bar-grid">
          <div class="image-bar image-bar--<?= esc($bottomBar, 'attr') ?>">
            <?php if ($block->bottomBarText()->isNotEmpty()): ?>
              <span class="image-bar-text"><?= $block->bottomBarText()->html() ?></span>
            <?php endif ?>
          </div>
        </div>
      <?php endif ?>
    </div>
    <?php if ($block->caption()->isNotEmpty()): ?>
      <figcaption><?= $block->caption()->html() ?></figcaption>
    <?php endif ?>
  </figure>
<?php endif ?>
