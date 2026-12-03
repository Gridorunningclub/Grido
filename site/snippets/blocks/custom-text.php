<?php
$weight = $block->weight()->or('regular')->value();
$size = $block->size()->isNotEmpty() ? (int) $block->size()->value() : 16;
$sizeClass = $size >= 32 ? ' block-text--large' : '';
?>
<div class="block-text block-text--<?= esc($weight, 'attr') ?><?= $sizeClass ?>" style="font-size: <?= $size ?>px;">
  <?= $block->text() ?>
</div>
