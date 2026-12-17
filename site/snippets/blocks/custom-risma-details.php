<?php
$linkedEventKey = trim($block->linkedEvent()->value() ?? '');
if ($linkedEventKey === '' && !empty($forceLinkedEvent)) {
  $linkedEventKey = trim((string) $forceLinkedEvent);
}
$linkedEvent = null;

if ($linkedEventKey !== '') {
  $todayStart = strtotime('today 00:00:00');
  foreach ($site->rismaEvents()->toStructure() as $event) {
    $key = trim($event->title()->value() ?? '') . '|' . trim($event->date()->value() ?? '');
    if ($key === $linkedEventKey) {
      $linkedEvent = $event;
      break;
    }
  }

  if (!$linkedEvent) {
    return;
  }

  $showPast = $block->showPast()->toBool() || !empty($forceShowPast);
  if (!$showPast) {
    $dateStr = trim($linkedEvent->date()->value() ?? '');
    $ts = $dateStr !== '' ? strtotime($dateStr . ' 23:59:59') : false;
    if ($ts === false || $ts < $todayStart) {
      return;
    }
  }
}

$titleField = $block->titleText()->isNotEmpty()
  ? $block->titleText()
  : ($linkedEvent ? $linkedEvent->title() : $block->titleText());

$dateField = $block->dateText();
if ($dateField->isEmpty() && $linkedEvent && $linkedEvent->date()->isNotEmpty()) {
  $parsedDate = strtotime($linkedEvent->date()->value());
  $dateField = new Kirby\Content\Field($block->parent(), 'dateText', $parsedDate ? date('d/m/Y', $parsedDate) : $linkedEvent->date()->value());
}

$timeField = $block->timeText();
if ($timeField->isEmpty() && $linkedEvent && $linkedEvent->time()->isNotEmpty()) {
  $timeField = new Kirby\Content\Field($block->parent(), 'timeText', substr($linkedEvent->time()->value(), 0, 5));
}

$eventTypeField = $block->eventTypeText()->isNotEmpty()
  ? $block->eventTypeText()
  : $block->locationText();

$items = [
  [
    'key'       => 'title',
    'tag'       => 'h2',
    'field'     => $titleField,
    'isHtml'    => false,
    'weight'    => $block->titleWeight()->or('bold')->value(),
    'size'      => $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 84,
    'color'     => $block->titleColor()->or('black')->value(),
    'bg'        => $block->titleBg()->or('none')->value(),
    'uppercase' => $block->titleUppercase()->isNotEmpty() ? $block->titleUppercase()->toBool() : true,
  ],
  [
    'key'       => 'date',
    'tag'       => 'p',
    'field'     => $dateField,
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
    'field'     => $timeField,
    'isHtml'    => false,
    'weight'    => $block->timeWeight()->or('medium')->value(),
    'size'      => $block->timeSize()->isNotEmpty() ? (int) $block->timeSize()->value() : 24,
    'color'     => $block->timeColor()->or('black')->value(),
    'bg'        => $block->timeBg()->or('none')->value(),
    'uppercase' => $block->timeUppercase()->toBool(),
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
    'key'       => 'location',
    'tag'       => 'p',
    'field'     => $eventTypeField,
    'isHtml'    => false,
    'weight'    => $block->eventTypeWeight()->or($block->locationWeight()->or('medium'))->value(),
    'size'      => $block->eventTypeSize()->isNotEmpty()
      ? (int) $block->eventTypeSize()->value()
      : ($block->locationSize()->isNotEmpty() ? (int) $block->locationSize()->value() : 24),
    'color'     => $block->eventTypeColor()->or($block->locationColor()->or('black'))->value(),
    'bg'        => $block->eventTypeBg()->or($block->locationBg()->or('none'))->value(),
    'uppercase' => $block->eventTypeUppercase()->isNotEmpty()
      ? $block->eventTypeUppercase()->toBool()
      : $block->locationUppercase()->toBool(),
  ],
];
?>
<div class="block-corri-details block-corri-details--risma">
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
    if ($buttonHref !== null) {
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
      <div class="<?= $btnClassAttr ?>" style="font-size: 20px;">
        <span class="block-text-content"><?= $buttonText->html() ?></span>
        <?php if ($buttonShowArrow): ?>
          <span class="cta-arrow" aria-hidden="true"></span>
        <?php endif ?>
      </div>
    <?php endif ?>
  <?php endif ?>
</div>
