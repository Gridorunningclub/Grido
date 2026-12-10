<?php
$newsletterLabel = $block->newsletterLabel()->or('iscriviti alla news letter')->html();
?>
<footer class="block-footer">
  <div class="footer-col-empty col-span-2" aria-hidden="true"></div>

  <div class="footer-col footer-col-3 col-span-1">
    <?php if ($block->col3Top()->isNotEmpty()): ?>
      <div class="footer-text footer-text--top">
        <?= $block->col3Top() ?>
      </div>
    <?php endif ?>

    <?php if ($block->col3Bottom()->isNotEmpty()): ?>
      <div class="footer-text footer-text--bottom">
        <?= $block->col3Bottom() ?>
      </div>
    <?php endif ?>
  </div>

  <div class="footer-col footer-col-4 col-span-1">
    <?php if ($block->col4Bottom()->isNotEmpty()): ?>
      <div class="footer-text footer-text--bottom">
        <?= $block->col4Bottom() ?>
      </div>
    <?php endif ?>
  </div>

  <div class="footer-col footer-col-56 col-span-2">
    <?php if ($block->newsletterText()->isNotEmpty()): ?>
      <div class="footer-text footer-text--newsletter">
        <?= $block->newsletterText() ?>
      </div>
    <?php endif ?>

    <button type="button" class="footer-newsletter-bar footer-newsletter-bar--link" data-newsletter-open aria-expanded="false">
      <span><?= $newsletterLabel ?></span>
      <span class="cta-arrow" aria-hidden="true"></span>
    </button>
  </div>
</footer>
