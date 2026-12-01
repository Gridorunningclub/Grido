<?php
$size = $block->size()->or('md')->value();
?>
<div class="block-spacer block-spacer--<?= esc($size, 'attr') ?>" aria-hidden="true"></div>
