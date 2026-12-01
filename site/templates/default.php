<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page->title()->html() ?> | <?= $site->title()->html() ?></title>
  <?= css(['assets/css/style.css', 'assets/css/grid.css']) ?>
</head>
<body>
  <?php snippet('header') ?>

  <main class="grid">
    <h1 class="col-full"><?= $page->title()->html() ?></h1>
  </main>
</body>
</html>

