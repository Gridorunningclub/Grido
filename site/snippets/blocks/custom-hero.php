<?php
$logo = $site->logo()->toFile();
$image = $block->image()->toFile();
$alt = $block->alt()->or($image?->alt())->or($site->title())->value();
?>
<div class="hero">
  <?php if ($logo): ?>
    <div class="hero-logo">
      <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
    </div>
  <?php endif ?>

  <div class="hero-media">
    <?php if ($image): ?>
      <img src="<?= $image->url() ?>" alt="<?= esc($alt, 'attr') ?>">
    <?php endif ?>
  </div>
</div>
