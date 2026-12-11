<?php
$logo = $site->logo()->toFile();
$image = $block->image()->toFile();
$alt = $block->alt()->or($image?->alt())->or($site->title())->value();
?>
<div class="hero" data-hero>
  <?php if ($logo): ?>
    <a class="hero-logo hero-logo--diff" href="<?= $site->url() ?>" data-hero-logo aria-label="<?= $site->title()->html() ?>">
      <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
    </a>
    <div class="hero-logo hero-logo--tint" data-hero-logo aria-hidden="true">
      <img src="<?= $logo->url() ?>" alt="">
    </div>
  <?php endif ?>

  <div class="hero-sticky" data-hero-stage>
    <div class="hero-media" data-hero-media>
      <?php if ($image): ?>
        <img src="<?= $image->url() ?>" alt="<?= esc($alt, 'attr') ?>">
      <?php endif ?>
      <div class="hero-media-bar-grid">
        <div class="hero-media-bar"></div>
      </div>
    </div>
  </div>
</div>
