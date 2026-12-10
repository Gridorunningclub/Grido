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
    <?php $isSingle = $events->count() === 1; ?>
    <div class="corri-events-grid<?= $isSingle ? ' corri-events-grid--single' : '' ?>">
      <?php foreach ($events as $event): ?>
        <?php
        $dateFormatted = $event->date()->isNotEmpty() ? $event->date()->toDate('d/m/Y') : '';
        $timeFormatted = $event->time()->isNotEmpty() ? substr($event->time()->value(), 0, 5) : '';
        $difficulty = strtoupper($event->difficulty()->or('')->value());
        $location = $event->location()->html();
        $bgImage = $event->image()->toFile();
        ?>
        <article class="corri-event-card col-span-2">
          <?php if ($bgImage): ?>
            <img class="corri-event-card-bg" src="<?= $bgImage->url() ?>" alt="<?= $event->title()->html() ?>">
          <?php endif ?>

          <div class="corri-event-card-content">
            <div class="corri-event-card-top">
              <div class="corri-event-datetime">
                <?php if ($dateFormatted !== ''): ?>
                  <time class="corri-tag corri-event-date" datetime="<?= esc($event->date()->value(), 'attr') ?>"><?= esc($dateFormatted) ?></time>
                <?php endif ?>
                <?php if ($timeFormatted !== ''): ?>
                  <span class="corri-tag corri-event-time"><?= esc($timeFormatted) ?></span>
                <?php endif ?>
              </div>

              <?php if ($difficulty !== ''): ?>
                <span class="corri-tag corri-event-difficulty" aria-label="Livello <?= esc($difficulty, 'attr') ?>"><?= esc($difficulty) ?></span>
              <?php endif ?>
            </div>

            <div class="corri-event-card-bottom">
              <h3 class="corri-event-title">
                <span class="corri-tag"><?= $event->title()->html() ?></span>
              </h3>

              <?php if ($event->location()->isNotEmpty()): ?>
                <p class="corri-event-location">
                  <span class="corri-tag"><?= $location ?></span>
                </p>
              <?php endif ?>
            </div>
          </div>
        </article>
      <?php endforeach ?>
      <?php if ($isSingle): ?>
        <?php $corriPage = $site->find('corri'); ?>
        <a class="corri-event-accent-bar" href="<?= $corriPage ? $corriPage->url() : '/corri' ?>">
          <span>scopri gli eventi</span>
          <span class="cta-arrow" aria-hidden="true"></span>
        </a>
      <?php endif ?>
    </div>
  <?php else: ?>
    <p class="corri-events-empty">Nessun evento in programma al momento.</p>
  <?php endif ?>
</div>
