<?php
$href = null;
$target = '';

if ($block->linkType()->or('page')->value() === 'page') {
  if ($targetPage = $block->page()->toPage()) {
    $href = $targetPage->url();
  }
} elseif ($block->url()->isNotEmpty()) {
  $href = $block->url()->value();
  if ($block->newTab()->toBool()) {
    $target = ' target="_blank" rel="noopener noreferrer"';
  }
}

$style = $block->style()->or('green')->value();
?>
<?php if ($href && $block->label()->isNotEmpty()): ?>
  <a class="block-button block-button--<?= esc($style, 'attr') ?>" href="<?= esc($href, 'attr') ?>"<?= $target ?>>
    <?= $block->label()->html() ?>
  </a>
<?php endif ?>
