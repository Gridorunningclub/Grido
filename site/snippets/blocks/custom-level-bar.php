<?php
$hasTitle = $block->title()->isNotEmpty();
$hasText = $block->text()->isNotEmpty();
$hasOverlay = $hasTitle || $hasText;
?>
<?php if ($block->letter()->isNotEmpty()): ?>
  <div class="block-level-bar">
    <div class="level-bar-wrapper<?= $hasOverlay ? ' has-overlay' : '' ?>"<?= $hasOverlay ? ' tabindex="0"' : '' ?>>
      <div class="level-bar">
        <div class="level-bar-circle">
          <span class="level-bar-glyph"><?= $block->letter()->html() ?></span>
        </div>
      </div>

      <?php if ($hasOverlay): ?>
        <div class="level-bar-card">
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
