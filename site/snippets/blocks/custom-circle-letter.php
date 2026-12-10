<?php
$letter = $block->letter();
$title  = $block->title();
$text   = $block->text();
$hasHoverText = $title->isNotEmpty() || $text->isNotEmpty();
?>
<?php if ($letter->isNotEmpty()): ?>
  <div class="block-circle-letter">
    <div class="circle-letter" tabindex="0">
      <span class="circle-letter-glyph"><?= $letter->html() ?></span>
    </div>
    <?php if ($hasHoverText): ?>
      <div class="circle-letter-panel" aria-hidden="true">
        <?php if ($title->isNotEmpty()): ?>
          <p class="circle-letter-panel-title"><?= $title->html() ?></p>
        <?php endif ?>
        <?php if ($text->isNotEmpty()): ?>
          <p class="circle-letter-panel-text"><?= nl2br($text->html()) ?></p>
        <?php endif ?>
      </div>
    <?php endif ?>
  </div>
<?php endif ?>
