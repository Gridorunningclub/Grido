<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page->title()->html() ?> | <?= $site->title()->html() ?></title>
  <?= css(['assets/css/tokens.css', 'assets/css/grid.css', 'assets/css/style.css']) ?>
</head>
<body>
  <?php snippet('header') ?>

  <main class="site-main">
    <?php snippet('layouts', ['layouts' => $page->layout()->toLayouts()]) ?>
  </main>
</body>
</html>
