<?php
$events = collection('corri');
$showPast = $block->showPast()->toBool();
$todayStart = strtotime('today 00:00:00');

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

$limit = $block->limit()->isNotEmpty() ? (int) $block->limit()->value() : 0;
if ($limit > 0) {
  $events = $events->limit($limit);
}
?>
<div class="block-corri-events">
  <?php if ($events->isNotEmpty()): ?>
    <ul class="corri-events-list">
      <?php foreach ($events as $event): ?>
        <?php
        $dateFormatted = $event->date()->isNotEmpty() ? $event->date()->toDate('d/m/Y') : '';
        $timeFormatted = $event->time()->isNotEmpty() ? substr($event->time()->value(), 0, 5) : '';
        $difficulty = strtoupper($event->difficulty()->or('')->value());
        $location = $event->location()->html();
        ?>
        <li class="corri-event-item">
          <div class="corri-event-datetime col-span-2">
            <?php if ($dateFormatted !== ''): ?>
              <time class="corri-event-date" datetime="<?= esc($event->date()->value(), 'attr') ?>"><?= esc($dateFormatted) ?></time>
            <?php endif ?>
            <?php if ($timeFormatted !== ''): ?>
              <span class="corri-event-time"><?= esc($timeFormatted) ?></span>
            <?php endif ?>
          </div>

          <div class="corri-event-title col-span-2">
            <?= $event->title()->html() ?>
          </div>

          <div class="corri-event-location col-span-1">
            <?= $location ?>
          </div>

          <div class="corri-event-difficulty col-span-1">
            <?php if ($difficulty !== ''): ?>
              <span class="corri-difficulty-badge" aria-label="Livello <?= esc($difficulty, 'attr') ?>"><?= esc($difficulty) ?></span>
            <?php endif ?>
          </div>
        </li>
      <?php endforeach ?>
    </ul>
  <?php else: ?>
    <p class="corri-events-empty">Nessun evento in programma al momento.</p>
  <?php endif ?>
</div>
