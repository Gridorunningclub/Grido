<?php
$logo = $site->logo()->toFile();
$image = $block->image()->toFile();
$alt = $block->alt()->or($image?->alt())->or($site->title())->value();
?>
<div class="hero" data-hero>
  <?php if ($logo): ?>
    <a class="hero-logo" href="<?= $site->url() ?>" data-hero-logo aria-label="<?= $site->title()->html() ?>" style="--logo-url: url('<?= esc($logo->url(), 'attr') ?>');">
      <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
      <span class="logo-difference-green" aria-hidden="true"></span>
    </a>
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
