<?php if ($image = $block->image()->toFile()): ?>
  <?php
  $alt = $block->alt()->or($image->alt())->or($image->filename())->value();
  $ratio = $block->ratio()->value();
  $imgStyle = $ratio ? ' style="aspect-ratio: ' . esc($ratio, 'attr') . ';"' : '';
  ?>
  <figure class="block-image">
    <img src="<?= $image->url() ?>" alt="<?= esc($alt, 'attr') ?>"<?= $imgStyle ?>>
    <?php if ($block->caption()->isNotEmpty()): ?>
      <figcaption><?= $block->caption()->html() ?></figcaption>
    <?php endif ?>
  </figure>
<?php endif ?>
