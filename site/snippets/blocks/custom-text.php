<?php
$weight = $block->weight()->or('regular')->value();
$size = $block->size()->isNotEmpty() ? (int) $block->size()->value() : 16;
$boxStyle = $block->boxStyle()->or('none')->value();

$classes = [
  'block-text',
  'block-text--' . $weight,
];

if ($size >= 32) {
  $classes[] = 'block-text--large';
}

if ($boxStyle !== 'none') {
  $classes[] = 'block-text--box';
  $classes[] = 'block-text--box-' . $boxStyle;
}
?>
<div class="<?= implode(' ', array_map(fn ($c) => esc($c, 'attr'), $classes)) ?>" style="font-size: <?= $size ?>px;">
  <?= $block->text() ?>
</div>
