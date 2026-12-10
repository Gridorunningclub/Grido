<?php
$layouts = $page->layout()->toLayouts();
$firstLayout = $layouts->first();
$hasHero = $firstLayout
  && $firstLayout->columns()->count() === 1
  && $firstLayout->columns()->first()->blocks()->count() === 1
  && $firstLayout->columns()->first()->blocks()->first()->type() === 'custom-hero';
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page->title()->html() ?> | <?= $site->title()->html() ?></title>
  <?= css(['assets/css/tokens.css', 'assets/css/grid.css', 'assets/css/style.css']) ?>
  <?php if ($hasHero): ?>
    <?= js('assets/js/hero.js', ['defer' => true]) ?>
  <?php endif ?>
  <?= js('assets/js/newsletter-modal.js', ['defer' => true]) ?>
</head>
<body<?= $hasHero ? ' class="has-hero"' : '' ?>>
  <?php snippet('header', ['hasHero' => $hasHero]) ?>

  <main class="site-main">
    <?php snippet('layouts', ['layouts' => $layouts]) ?>
  </main>
</body>
</html>
