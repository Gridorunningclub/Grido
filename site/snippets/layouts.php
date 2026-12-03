<?php
/** @var Kirby\Cms\Layouts $layouts */
?>
<?php foreach ($layouts as $layout): ?>
  <?php
  $bg = $layout->attrs()->background()->or('white')->value();
  $sectionId = $layout->attrs()->id()->isNotEmpty()
    ? ' id="' . esc($layout->attrs()->id()->value(), 'attr') . '"'
    : '';

  $columns = $layout->columns();
  $isHeroOnly = $columns->count() === 1
    && $columns->first()->blocks()->count() === 1
    && $columns->first()->blocks()->first()->type() === 'custom-hero';

  $layoutClasses = [
    'page-layout',
    'page-layout--bg-' . $bg,
    'grid',
  ];

  if ($layout->attrs()->flushTop()->toBool()) {
    $layoutClasses[] = 'page-layout--flush-top';
  }

  if ($layout->attrs()->flushBottom()->toBool()) {
    $layoutClasses[] = 'page-layout--flush-bottom';
  }
  ?>
  <?php if ($isHeroOnly): ?>
    <section<?= $sectionId ?> class="page-layout-hero">
      <?= $columns->first()->blocks() ?>
    </section>
  <?php else: ?>
    <section<?= $sectionId ?> class="<?= implode(' ', array_map(fn ($c) => esc($c, 'attr'), $layoutClasses)) ?>">
      <?php foreach ($columns as $column): ?>
        <div class="layout-column col-span-<?= $column->span(6) ?>">
          <?= $column->blocks() ?>
        </div>
      <?php endforeach ?>
    </section>
  <?php endif ?>
<?php endforeach ?>
