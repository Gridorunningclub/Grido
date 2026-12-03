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
  ?>
  <?php if ($isHeroOnly): ?>
    <section<?= $sectionId ?> class="page-layout-hero">
      <?= $columns->first()->blocks() ?>
    </section>
  <?php else: ?>
    <section<?= $sectionId ?> class="page-layout page-layout--bg-<?= esc($bg, 'attr') ?> grid">
      <?php foreach ($columns as $column): ?>
        <div class="layout-column col-span-<?= $column->span(6) ?>">
          <?= $column->blocks() ?>
        </div>
      <?php endforeach ?>
    </section>
  <?php endif ?>
<?php endforeach ?>
