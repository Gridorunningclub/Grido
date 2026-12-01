<?php
$weight = $block->weight()->or('regular')->value();
?>
<div class="block-text block-text--<?= esc($weight, 'attr') ?>">
  <?= $block->text() ?>
</div>
