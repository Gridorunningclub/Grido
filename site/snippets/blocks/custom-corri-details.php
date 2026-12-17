<?php
$items = [
  [
    'key'       => 'title',
    'tag'       => 'h2',
    'field'     => $block->titleText(),
    'isHtml'    => false,
    'weight'    => $block->titleWeight()->or('bold')->value(),
    'size'      => $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 40,
    'color'     => $block->titleColor()->or('black')->value(),
    'bg'        => $block->titleBg()->or('none')->value(),
    'uppercase' => $block->titleUppercase()->isNotEmpty() ? $block->titleUppercase()->toBool() : true,
  ],
  [
    'key'       => 'date',
    'tag'       => 'p',
    'field'     => $block->dateText(),
    'isHtml'    => false,
    'weight'    => $block->dateWeight()->or('medium')->value(),
    'size'      => $block->dateSize()->isNotEmpty() ? (int) $block->dateSize()->value() : 24,
    'color'     => $block->dateColor()->or('black')->value(),
    'bg'        => $block->dateBg()->or('none')->value(),
    'uppercase' => $block->dateUppercase()->toBool(),
  ],
  [
    'key'       => 'group-size',
    'tag'       => 'p',
    'field'     => $block->groupSizeText(),
    'isHtml'    => false,
    'weight'    => $block->groupSizeWeight()->or('medium')->value(),
    'size'      => $block->groupSizeSize()->isNotEmpty() ? (int) $block->groupSizeSize()->value() : 24,
    'color'     => $block->groupSizeColor()->or('black')->value(),
    'bg'        => $block->groupSizeBg()->or('none')->value(),
    'uppercase' => $block->groupSizeUppercase()->toBool(),
  ],
  [
    'key'       => 'description',
    'tag'       => 'div',
    'field'     => $block->descriptionText(),
    'isHtml'    => true,
    'weight'    => $block->descriptionWeight()->or('regular')->value(),
    'size'      => $block->descriptionSize()->isNotEmpty() ? (int) $block->descriptionSize()->value() : 24,
    'color'     => $block->descriptionColor()->or('black')->value(),
    'bg'        => $block->descriptionBg()->or('none')->value(),
    'uppercase' => $block->descriptionUppercase()->toBool(),
  ],
  [
    'key'       => 'time',
    'tag'       => 'p',
    'field'     => $block->timeText(),
    'isHtml'    => false,
    'weight'    => $block->timeWeight()->or('medium')->value(),
    'size'      => $block->timeSize()->isNotEmpty() ? (int) $block->timeSize()->value() : 24,
    'color'     => $block->timeColor()->or('black')->value(),
    'bg'        => $block->timeBg()->or('none')->value(),
    'uppercase' => $block->timeUppercase()->toBool(),
  ],
  [
    'key'       => 'location',
    'tag'       => 'p',
    'field'     => $block->locationText(),
    'isHtml'    => false,
    'weight'    => $block->locationWeight()->or('medium')->value(),
    'size'      => $block->locationSize()->isNotEmpty() ? (int) $block->locationSize()->value() : 24,
    'color'     => $block->locationColor()->or('black')->value(),
    'bg'        => $block->locationBg()->or('none')->value(),
    'uppercase' => $block->locationUppercase()->toBool(),
  ],
];
$showDifficulty = $block->showDifficulty()->isNotEmpty() ? $block->showDifficulty()->toBool() : true;
$defaultDifficulty = strtoupper($block->defaultDifficulty()->or('s')->value());
$difficultyLevels = [
  'S' => 'Sereno',
  'N' => 'Nuvoloso',
  'T' => 'Tempesta',
];
?>
<div class="block-corri-details"<?= $showDifficulty && $defaultDifficulty !== '' ? ' data-selected-difficulty="' . esc($defaultDifficulty, 'attr') . '"' : '' ?>>
  <?php foreach ($items as $item): ?>
    <?php if ($item['field']->isNotEmpty()): ?>
      <?php
      $classes = [
        'corri-detail-item',
        'corri-detail-item--' . $item['key'],
        'corri-detail-item--' . $item['weight'],
        'corri-detail-item--color-' . $item['color'],
        'corri-detail-item--bg-' . $item['bg'],
      ];
      if ($item['uppercase']) {
        $classes[] = 'corri-detail-item--uppercase';
      }
      $tag = $item['tag'];
      ?>
      <<?= $tag ?> class="<?= esc(implode(' ', $classes), 'attr') ?>" style="font-size: <?= $item['size'] ?>px;">
        <?= $item['isHtml'] ? $item['field'] : $item['field']->html() ?>
      </<?= $tag ?>>
    <?php endif ?>
  <?php endforeach ?>

  <?php if ($showDifficulty): ?>
    <div class="corri-detail-difficulties" aria-label="Livelli di difficoltà">
      <?php foreach ($difficultyLevels as $code => $label): ?>
        <?php $isSelected = $code === $defaultDifficulty; ?>
        <span
          class="corri-difficulty-circle<?= $isSelected ? ' is-selected' : '' ?>"
          aria-label="Difficoltà <?= esc($label, 'attr') ?> (<?= esc($code, 'attr') ?>)"
          title="<?= esc($label, 'attr') ?>"
        ><?= esc($code) ?></span>
      <?php endforeach ?>
    </div>
  <?php endif ?>

  <?php
  $buttonText = $block->buttonText();
  if ($buttonText->isNotEmpty()):
    $buttonStyle = $block->buttonStyle()->or('green-black')->value();
    $buttonShowArrow = $block->buttonShowArrow()->isNotEmpty() ? $block->buttonShowArrow()->toBool() : true;
    $buttonLinkedPage = $block->buttonLink()->toPage();
    $buttonHref = $buttonLinkedPage
      ? $buttonLinkedPage->url()
      : ($block->buttonUrl()->isNotEmpty() ? $block->buttonUrl()->value() : null);
    $isExternal = !$buttonLinkedPage && $buttonHref !== null;

    $btnClasses = [
      'corri-detail-cta',
      'block-text',
      'block-text--bold',
      'block-text--box',
      'block-text--box-' . $buttonStyle,
    ];
    if ($buttonShowArrow) {
      $btnClasses[] = 'block-text--has-arrow';
    }
    if ($buttonHref !== null || true) {
      $btnClasses[] = 'block-text--link';
    }
    $btnClassAttr = implode(' ', array_map(fn ($c) => esc($c, 'attr'), $btnClasses));
  ?>
    <?php if ($buttonHref !== null): ?>
      <a
        href="<?= esc($buttonHref, 'attr') ?>"
        class="<?= $btnClassAttr ?>"
        style="font-size: 20px;"
        <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
      >
        <span class="block-text-content"><?= $buttonText->html() ?></span>
        <?php if ($buttonShowArrow): ?>
          <span class="cta-arrow" aria-hidden="true"></span>
        <?php endif ?>
      </a>
    <?php else: ?>
      <div class="corri-detail-cta-wrap" data-partecipa-wrap>
        <button
          type="button"
          class="<?= $btnClassAttr ?> corri-detail-cta--button"
          style="font-size: 20px;"
          data-partecipa-open
          aria-expanded="false"
        >
          <span class="block-text-content"><?= $buttonText->html() ?></span>
          <?php if ($buttonShowArrow): ?>
            <span class="cta-arrow" aria-hidden="true"></span>
          <?php endif ?>
        </button>
        <div class="partecipa-drawer" data-partecipa-drawer aria-hidden="true">
          <form class="partecipa-bar" data-partecipa-form novalidate>
            <input
              type="email"
              name="email"
              class="newsletter-bar-input"
              placeholder="inserisci la tua email"
              aria-label="Indirizzo email per partecipare"
              required
              autocomplete="email"
              data-partecipa-input
            >
            <button type="submit" class="newsletter-bar-submit" aria-label="Invia partecipazione">invia</button>
            <button type="button" class="newsletter-bar-close" data-partecipa-close aria-label="Chiudi">&times;</button>
          </form>
        </div>
      </div>
    <?php endif ?>
  <?php endif ?>
</div>
