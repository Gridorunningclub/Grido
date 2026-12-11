<?php
$members = $block->members()->toStructure();
$label = $block->label();
$weight = $block->weight()->or('medium')->value();
$size = $block->size()->isNotEmpty() ? (int) $block->size()->value() : 85;
$total = $members->count();

$buttonText = $block->buttonText();
$buttonStyle = $block->buttonStyle()->or('green-black')->value();
$buttonShowArrow = $block->buttonShowArrow()->isNotEmpty() ? $block->buttonShowArrow()->toBool() : true;
$buttonLinkedPage = $block->buttonLink()->toPage();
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

      <?php if ($buttonText->isNotEmpty()): ?>
        <?php
        $btnClasses = [
          'collective-members-cta',
          'block-text',
          'block-text--bold',
          'block-text--box',
          'block-text--box-' . $buttonStyle,
        ];
        if ($buttonShowArrow) {
          $btnClasses[] = 'block-text--has-arrow';
        }
        if ($buttonLinkedPage) {
          $btnClasses[] = 'block-text--link';
        }
        $btnClassAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $btnClasses));
        ?>
        <?php if ($buttonLinkedPage): ?>
          <a href="<?= $buttonLinkedPage->url() ?>" class="<?= $btnClassAttr ?>" style="font-size: 24px;">
            <span class="block-text-content"><?= $buttonText->html() ?></span>
            <?php if ($buttonShowArrow): ?>
              <span class="cta-arrow" aria-hidden="true"></span>
            <?php endif ?>
          </a>
        <?php else: ?>
          <div class="<?= $btnClassAttr ?>" style="font-size: 24px;">
            <span class="block-text-content"><?= $buttonText->html() ?></span>
            <?php if ($buttonShowArrow): ?>
              <span class="cta-arrow" aria-hidden="true"></span>
            <?php endif ?>
          </div>
        <?php endif ?>
      <?php endif ?>
    </div>
  </div>
<?php endif ?>
