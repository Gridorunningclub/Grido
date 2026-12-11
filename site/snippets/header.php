<header class="site-header grid">
  <?php snippet('menu') ?>
</header>

<?php if (empty($hasHero) && ($logo = $site->logo()->toFile())): ?>
  <a class="site-logo-docked" href="<?= $site->url() ?>" aria-label="<?= $site->title()->html() ?>" style="--logo-url: url('<?= esc($logo->url(), 'attr') ?>');">
    <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
    <span class="logo-difference-green" aria-hidden="true"></span>
  </a>
<?php endif ?>
