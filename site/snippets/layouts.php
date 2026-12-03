<?php
/** @var Kirby\Cms\Layouts $layouts */
$items = array_values($layouts->data());
$total = count($items);

$renderSection = function ($layout, array $extraClasses = []) {
  $bg = $layout->attrs()->background()->or('white')->value();
  $sectionId = $layout->attrs()->id()->isNotEmpty()
    ? ' id="' . esc($layout->attrs()->id()->value(), 'attr') . '"'
    : '';

  $columns = $layout->columns();
  $isHeroOnly = $columns->count() === 1
    && $columns->first()->blocks()->count() === 1
    && $columns->first()->blocks()->first()->type() === 'custom-hero';

  if ($isHeroOnly) {
    echo '<section' . $sectionId . ' class="page-layout-hero">';
    echo $columns->first()->blocks();
    echo '</section>';
    return;
  }

  $layoutClasses = array_merge([
    'page-layout',
    'page-layout--bg-' . $bg,
    'grid',
  ], $extraClasses);

  if ($layout->attrs()->flushTop()->toBool()) {
    $layoutClasses[] = 'page-layout--flush-top';
  }

  if ($layout->attrs()->flushBottom()->toBool()) {
    $layoutClasses[] = 'page-layout--flush-bottom';
  } elseif ($layout->attrs()->gapBottom()->toBool()) {
    $layoutClasses[] = 'page-layout--gap-bottom';
  }

  $classAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $layoutClasses));
  echo '<section' . $sectionId . ' class="' . $classAttr . '">';
  foreach ($columns as $column) {
    echo '<div class="layout-column col-span-' . $column->span(6) . '">';
    echo $column->blocks();
    echo '</div>';
  }
  echo '</section>';
};
?>
<?php for ($i = 0; $i < $total; $i++): ?>
  <?php
  $current = $items[$i];
  $next = $items[$i + 1] ?? null;
  $hasOverlayNext = $next && $next->attrs()->overlayPrev()->toBool();
  ?>
  <?php if ($hasOverlayNext): ?>
    <div class="page-layout-overlay-group">
      <?php $renderSection($current, ['page-layout--flush-bottom']) ?>
      <?php $renderSection($next, ['page-layout--overlay']) ?>
    </div>
    <?php $i++; ?>
  <?php else: ?>
    <?php $renderSection($current) ?>
  <?php endif ?>
<?php endfor ?>
