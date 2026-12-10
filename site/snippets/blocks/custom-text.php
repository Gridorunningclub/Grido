<?php
$weight = $block->weight()->or('regular')->value();
$size = $block->size()->isNotEmpty() ? (int) $block->size()->value() : 16;
$boxStyle = $block->boxStyle()->or('none')->value();
$showArrow = $block->showArrow()->toBool();
$linkedPage = $block->linkPage()->toPage();

$classes = [
  'block-text',
  'block-text--' . $weight,
];

if ($size >= 32) {
  $classes[] = 'block-text--large';
}

if ($boxStyle !== 'none') {
  $classes[] = 'block-text--box';
  $classes[] = 'block-text--box-' . $boxStyle;
}

if ($showArrow) {
  $classes[] = 'block-text--has-arrow';
}

if ($linkedPage) {
  $classes[] = 'block-text--link';
}

$tag = $linkedPage ? 'a' : 'div';
$hrefAttr = $linkedPage ? ' href="' . esc($linkedPage->url(), 'attr') . '"' : '';
?>
<<?= $tag ?><?= $hrefAttr ?> class="<?= implode(' ', array_map(fn ($c) => esc($c, 'attr'), $classes)) ?>" style="font-size: <?= $size ?>px;">
  <?php if ($showArrow): ?>
    <div class="block-text-content"><?= $block->text() ?></div>
    <span class="cta-arrow" aria-hidden="true"></span>
  <?php else: ?>
    <?= $block->text() ?>
  <?php endif ?>
</<?= $tag ?>>
