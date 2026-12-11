<?php
$members = $block->members()->toStructure();
$weight = $block->weight()->or('medium')->value();
$size = $block->size()->isNotEmpty() ? (int) $block->size()->value() : 85;
$total = $members->count();
?>
<?php if ($total > 0): ?>
  <div class="block-collective-members block-collective-members--<?= esc($weight, 'attr') ?>" style="font-size: <?= $size ?>px;">
    <p class="collective-members-list">
      <?php $i = 0; ?>
      <?php foreach ($members as $member): ?>
        <?php $img = $member->image()->toFile(); ?>
        <span class="collective-member" tabindex="0">
          <span class="collective-member-name"><?= $member->name()->html() ?></span>
          <span class="collective-member-preview" aria-hidden="true">
            <?php if ($img): ?>
              <img src="<?= $img->url() ?>" alt="<?= $member->name()->html() ?>">
            <?php endif ?>
          </span>
        </span><?php if ($i < $total - 1): ?><span class="collective-member-sep">, </span><?php endif ?>
        <?php $i++; ?>
      <?php endforeach ?>
    </p>
  </div>
<?php endif ?>
