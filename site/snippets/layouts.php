<?php
/** @var Kirby\Cms\Layouts $layouts */
$items = array_values($layouts->data());
$total = count($items);
$lastNegozioProduct = null;

$renderSection = function ($layout, array $extraClasses = []) use (&$lastNegozioProduct) {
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

  $hasRismaCardBlock = false;
  $hasRismaDetailsBlock = false;
  $rismaShowPast = false;
  $rismaCardLinkedEvent = '';
  $rismaDetailsLinkedEvent = '';

  foreach ($columns as $column) {
    foreach ($column->blocks() as $block) {
      if ($block->type() === 'custom-negozio-products') {
        $cardProd = $block->cardProduct()->toPage();
        if ($cardProd) {
          $lastNegozioProduct = $cardProd;
        }
      }
      if ($block->type() === 'custom-risma-events') {
        $hasRismaCardBlock = true;
        if ($block->showPast()->toBool()) {
          $rismaShowPast = true;
        }
        $key = trim($block->linkedEvent()->value() ?? '');
        if ($key !== '') {
          $rismaCardLinkedEvent = $key;
        }
      } elseif ($block->type() === 'custom-risma-details') {
        $hasRismaDetailsBlock = true;
        if ($block->showPast()->toBool()) {
          $rismaShowPast = true;
        }
        $key = trim($block->linkedEvent()->value() ?? '');
        if ($key !== '') {
          $rismaDetailsLinkedEvent = $key;
        }
      }
    }
  }

  $renderedColumns = [];
  foreach ($columns as $column) {
    $colHtml = '';
    foreach ($column->blocks() as $block) {
      if ($block->type() === 'custom-risma-events' || $block->type() === 'custom-risma-details') {
        $params = ['block' => $block];
        if ($rismaShowPast) {
          $params['forceShowPast'] = true;
        }
        if ($block->type() === 'custom-risma-events' && $rismaCardLinkedEvent === '' && $rismaDetailsLinkedEvent !== '') {
          $params['forceLinkedEvent'] = $rismaDetailsLinkedEvent;
        } elseif ($block->type() === 'custom-risma-details' && $rismaDetailsLinkedEvent === '' && $rismaCardLinkedEvent !== '') {
          $params['forceLinkedEvent'] = $rismaCardLinkedEvent;
        }
        $colHtml .= snippet('blocks/' . $block->type(), $params, true);
      } elseif ($block->type() === 'custom-double-text' && $lastNegozioProduct) {
        $colHtml .= snippet('blocks/custom-double-text', ['block' => $block, 'inferredProduct' => $lastNegozioProduct], true);
      } else {
        $colHtml .= (string) $block;
      }
    }
    $renderedColumns[] = [
      'span' => $column->span(6),
      'html' => $colHtml,
    ];
  }

  if ($hasRismaCardBlock && $hasRismaDetailsBlock) {
    $combinedHtml = implode('', array_column($renderedColumns, 'html'));
    $hasVisibleCard = str_contains($combinedHtml, 'corri-event-card');
    $hasVisibleDetails = str_contains($combinedHtml, 'block-corri-details--risma');
    if (!$hasVisibleCard || !$hasVisibleDetails) {
      return;
    }
  }

  $classAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $layoutClasses));
  echo '<section' . $sectionId . ' class="' . $classAttr . '">';
  foreach ($renderedColumns as $col) {
    echo '<div class="layout-column col-span-' . $col['span'] . '">';
    echo $col['html'];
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
