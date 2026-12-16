<header class="site-header grid">
  <?php if (!empty($backLink)): ?>
    <a class="product-detail-back" href="<?= $backLink['url'] ?>">&larr; <?= html($backLink['label']) ?></a>
  <?php endif ?>
  <?php snippet('menu') ?>
</header>

<?php if (empty($hasHero) && ($logo = $site->logo()->toFile())): ?>
  <a class="site-logo-docked site-logo-docked--diff" href="<?= $site->url() ?>" aria-label="<?= $site->title()->html() ?>">
    <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
  </a>
  <div class="site-logo-docked site-logo-docked--tint" aria-hidden="true">
    <img src="<?= $logo->url() ?>" alt="">
  </div>
<?php endif ?>
