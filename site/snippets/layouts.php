<?php
/** @var Kirby\Cms\Layouts $layouts */
?>
<?php foreach ($layouts as $layout): ?>
  <?php
  $bg = $layout->attrs()->background()->or('white')->value();
  $sectionId = $layout->attrs()->id()->isNotEmpty()
    ? ' id="' . esc($layout->attrs()->id()->value(), 'attr') . '"'
    : '';
  ?>
  <section<?= $sectionId ?> class="page-layout page-layout--bg-<?= esc($bg, 'attr') ?> grid">
    <?php foreach ($layout->columns() as $column): ?>
      <div class="layout-column col-span-<?= $column->span(6) ?>">
        <?= $column->blocks() ?>
      </div>
    <?php endforeach ?>
  </section>
<?php endforeach ?>
