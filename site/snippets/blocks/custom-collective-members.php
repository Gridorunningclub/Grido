<?php
$members = $block->members()->toStructure();
$label = $block->label();
$weight = $block->weight()->or('medium')->value();
$size = $block->size()->isNotEmpty() ? (int) $block->size()->value() : 85;
$total = $members->count();
?>
<?php if ($total > 0): ?>
  <div class="block-collective-members block-collective-members--<?= esc($weight, 'attr') ?>" style="font-size: <?= $size ?>px;">
    <div class="collective-members-wrap">
      <?php if ($label->isNotEmpty()): ?>
        <p class="collective-members-label"><?= $label->html() ?></p>
      <?php endif ?>
      <p class="collective-members-list"><?php
        $i = 0;
        foreach ($members as $member):
          $img = $member->image()->toFile();
          echo '<span class="collective-member" tabindex="0">';
          echo '<span class="collective-member-name">' . $member->name()->html() . '</span>';
          echo '<span class="collective-member-preview" aria-hidden="true">';
          if ($img) {
            echo '<img src="' . $img->url() . '" alt="' . $member->name()->html() . '">';
          }
          echo '</span></span>';
          if ($i < $total - 1) {
            echo '<span class="collective-member-sep">, </span>';
          }
          $i++;
        endforeach;
      ?></p>
    </div>
  </div>
<?php endif ?>
