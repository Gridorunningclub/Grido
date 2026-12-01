<?php
$allowedLevels = ['h1', 'h2', 'h3', 'h4'];
$level = in_array($block->level()->value(), $allowedLevels, true) ? $block->level()->value() : 'h2';
$size = $block->size()->or('lg')->value();
$weight = $block->weight()->or('medium')->value();
?>
<<?= $level ?> class="block-heading block-heading--<?= esc($size, 'attr') ?> block-heading--<?= esc($weight, 'attr') ?>">
  <?= $block->text()->html() ?>
</<?= $level ?>>
