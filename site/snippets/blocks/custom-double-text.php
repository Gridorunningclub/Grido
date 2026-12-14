<?php
$boxes = [
  [
    'field'     => $block->text1(),
    'weight'    => $block->weight1()->or('medium')->value(),
    'size'      => $block->size1()->isNotEmpty() ? (int) $block->size1()->value() : 40,
    'color'     => $block->color1()->or('black')->value(),
    'bg'        => $block->bg1()->or('none')->value(),
    'uppercase' => $block->uppercase1()->toBool(),
  ],
  [
    'field'     => $block->text2(),
    'weight'    => $block->weight2()->or('regular')->value(),
    'size'      => $block->size2()->isNotEmpty() ? (int) $block->size2()->value() : 24,
    'color'     => $block->color2()->or('black')->value(),
    'bg'        => $block->bg2()->or('none')->value(),
    'uppercase' => $block->uppercase2()->toBool(),
  ],
];
?>
<div class="block-double-text">
  <?php foreach ($boxes as $box): ?>
    <?php if ($box['field']->isNotEmpty()): ?>
      <?php
      $classes = [
        'double-text-item',
        'double-text-item--' . $box['weight'],
        'double-text-item--color-' . $box['color'],
        'double-text-item--bg-' . $box['bg'],
      ];
      if ($box['size'] >= 32) {
        $classes[] = 'double-text-item--large';
      }
      if ($box['uppercase']) {
        $classes[] = 'double-text-item--uppercase';
      }
      ?>
      <div class="<?= esc(implode(' ', $classes), 'attr') ?>" style="font-size: <?= $box['size'] ?>px;">
        <?= $box['field'] ?>
      </div>
    <?php endif ?>
  <?php endforeach ?>
</div>
