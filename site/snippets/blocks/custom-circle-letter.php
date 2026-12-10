<?php if ($block->letter()->isNotEmpty()): ?>
  <div class="block-circle-letter">
    <div class="circle-letter" tabindex="0">
      <span class="circle-letter-glyph"><?= $block->letter()->html() ?></span>
    </div>
  </div>
<?php endif ?>
