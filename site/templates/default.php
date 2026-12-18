<?php
$layouts = $page->layout()->toLayouts();
$firstLayout = $layouts->first();
$hasHero = $firstLayout
  && $firstLayout->columns()->count() === 1
  && $firstLayout->columns()->first()->blocks()->count() === 1
  && $firstLayout->columns()->first()->blocks()->first()->type() === 'custom-hero';

$sideButtons = [];
$rismaSource = null;
$isRismaSubpage = false;
if ($page->intendedTemplate()->name() === 'risma') {
  $rismaSource = $page;
} else {
  $rismaParent = $page->parents()->filterBy('intendedTemplate', 'risma')->first();
  if ($rismaParent) {
    $rismaSource = $rismaParent;
    $isRismaSubpage = true;
  }
}

if ($rismaSource) {
  for ($i = 1; $i <= 3; $i++) {
    $linkedPage = $rismaSource->content()->get("button{$i}page")->toPage();
    $customUrl = $rismaSource->content()->get("button{$i}url")->value();
    $url = $linkedPage ? $linkedPage->url() : $customUrl;
    $labelField = $rismaSource->content()->get("button{$i}label");
    $label = $labelField->isNotEmpty()
      ? $labelField->value()
      : ($linkedPage ? $linkedPage->title()->value() : "Pulsante {$i}");
    $arrowField = $rismaSource->content()->get("button{$i}arrow");
    $showArrow = $arrowField->isEmpty() ? true : $arrowField->toBool();
    $isActive = $linkedPage && ($linkedPage->id() === $page->id() || $page->parents()->has($linkedPage));
    $sideButtons[] = [
      'label' => $label,
      'url' => $url,
      'arrow' => $showArrow,
      'active' => $isActive,
    ];
  }
}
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
  <?php else: ?>
    <?= js('assets/js/logo-footer.js', ['defer' => true]) ?>
  <?php endif ?>
  <?= js('assets/js/newsletter-modal.js', ['defer' => true]) ?>
  <?= js('assets/js/mobile.js', ['defer' => true]) ?>
</head>
<?php
$bodyClasses = [];
if ($hasHero) {
  $bodyClasses[] = 'has-hero';
}
if ($isRismaSubpage) {
  $bodyClasses[] = 'is-risma-subpage';
}
?>
<body<?= !empty($bodyClasses) ? ' class="' . implode(' ', $bodyClasses) . '"' : '' ?>>
  <?php snippet('header', ['hasHero' => $hasHero, 'sideButtons' => $sideButtons]) ?>

  <main class="site-main">
    <?php snippet('layouts', ['layouts' => $layouts]) ?>
    <?php snippet('footer') ?>
  </main>

  <div class="newsletter-drawer grid" data-newsletter-drawer aria-hidden="true">
    <form class="newsletter-bar col-span-2" data-newsletter-form novalidate>
      <input
        type="email"
        name="email"
        class="newsletter-bar-input"
        placeholder="inserisci la tua email"
        aria-label="Indirizzo email per la newsletter"
        required
        autocomplete="email"
        data-newsletter-input
      >
      <button type="submit" class="newsletter-bar-submit" aria-label="Invia iscrizione">invia</button>
      <button type="button" class="newsletter-bar-close" data-newsletter-close aria-label="Chiudi">&times;</button>
    </form>
  </div>
</body>
</html>
