<header class="site-header grid">
  <?php snippet('menu') ?>
</header>

<?php if (empty($hasHero) && ($logo = $site->logo()->toFile())): ?>
  <a class="site-logo-docked" href="<?= $site->url() ?>" aria-label="<?= $site->title()->html() ?>">
    <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
  </a>
<?php endif ?>
