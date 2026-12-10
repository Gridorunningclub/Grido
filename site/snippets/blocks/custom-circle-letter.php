<?php
$hasTitle = $block->title()->isNotEmpty();
$hasText = $block->text()->isNotEmpty();
$hasOverlay = $hasTitle || $hasText;
?>
<?php if ($block->letter()->isNotEmpty()): ?>
  <div class="block-circle-letter">
    <div class="circle-letter-wrapper<?= $hasOverlay ? ' has-overlay' : '' ?>"<?= $hasOverlay ? ' tabindex="0"' : '' ?>>
      <div class="circle-letter">
        <span class="circle-letter-glyph"><?= $block->letter()->html() ?></span>
      </div>

      <?php if ($hasOverlay): ?>
        <div class="circle-letter-card">
          <?php if ($hasTitle): ?>
            <h3 class="circle-letter-card-title"><?= $block->title()->html() ?></h3>
          <?php endif ?>
          <?php if ($hasText): ?>
            <p class="circle-letter-card-text"><?= nl2br($block->text()->html()) ?></p>
          <?php endif ?>
        </div>
      <?php endif ?>
    </div>
  </div>
<?php endif ?>
