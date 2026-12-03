<?php if ($image = $block->image()->toFile()): ?>
  <?php
  $alt = $block->alt()->or($image->alt())->or($image->filename())->value();
  $ratio = $block->ratio()->value();
  $imgStyle = $ratio ? ' style="aspect-ratio: ' . esc($ratio, 'attr') . ';"' : '';
  $bottomBar = $block->bottomBar()->or('none')->value();
  ?>
  <figure class="block-image">
    <div class="block-image-frame">
      <img src="<?= $image->url() ?>" alt="<?= esc($alt, 'attr') ?>"<?= $imgStyle ?>>
      <?php if ($bottomBar !== 'none'): ?>
        <div class="image-bar-grid">
          <div class="image-bar image-bar--<?= esc($bottomBar, 'attr') ?>"></div>
        </div>
      <?php endif ?>
    </div>
    <?php if ($block->caption()->isNotEmpty()): ?>
      <figcaption><?= $block->caption()->html() ?></figcaption>
    <?php endif ?>
  </figure>
<?php endif ?>
