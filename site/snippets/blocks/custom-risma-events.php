<?php
$events = collection('risma-eventi');
$linkedEventKey = trim($block->linkedEvent()->value() ?? '');
if ($linkedEventKey === '' && !empty($forceLinkedEvent)) {
  $linkedEventKey = trim((string) $forceLinkedEvent);
}
$showPast = $block->showPast()->toBool() || !empty($forceShowPast);
$todayStart = strtotime('today 00:00:00');

if ($linkedEventKey !== '') {
  $events = $events->filter(function ($event) use ($linkedEventKey) {
    $key = trim($event->title()->value() ?? '') . '|' . trim($event->date()->value() ?? '');
    return $key === $linkedEventKey;
  });
}

if (!$showPast) {
  $events = $events->filter(function ($event) use ($todayStart) {
    $dateStr = trim($event->date()->value() ?? '');
    if ($dateStr === '') {
      return false;
    }
    $ts = strtotime($dateStr . ' 23:59:59');
    return $ts !== false && $ts >= $todayStart;
  });
}

if ($linkedEventKey === '') {
  $limit = $block->limit()->isNotEmpty() ? (int) $block->limit()->value() : 0;
  if ($limit > 0) {
    $events = $events->limit($limit);
  }
}

if ($linkedEventKey !== '' && $events->isEmpty()) {
  return;
}
?>
<div class="block-corri-events">
  <?php if ($events->isNotEmpty()): ?>
    <?php $isSingle = $events->count() === 1; ?>
    <div class="corri-events-grid<?= $isSingle ? ' corri-events-grid--single' : '' ?>">
      <?php foreach ($events as $event): ?>
        <?php $bgImage = $event->image()->toFile(); ?>
        <article class="corri-event-card col-span-2" aria-label="<?= $event->title()->html() ?>">
          <?php if ($bgImage): ?>
            <img class="corri-event-card-bg" src="<?= $bgImage->url() ?>" alt="<?= $event->title()->html() ?>">
          <?php endif ?>
        </article>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <p class="corri-events-empty">Nessun evento in programma al momento.</p>
  <?php endif ?>
</div>
