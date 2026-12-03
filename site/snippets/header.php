<header class="site-header grid">
  <?php if (!$page->isHomePage() && ($logo = $site->logo()->toFile())): ?>
    <a class="site-logo" href="<?= $site->url() ?>">
      <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
    </a>
  <?php endif ?>

  <?php snippet('menu') ?>
</header>
