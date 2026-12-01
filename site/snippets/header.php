<header class="site-header grid">
  <a class="site-logo" href="<?= $site->url() ?>">
    <?php if ($logo = $site->logo()->toFile()): ?>
      <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
    <?php else: ?>
      <span><?= $site->title()->html() ?></span>
    <?php endif ?>
  </a>

  <?php snippet('menu') ?>
</header>
