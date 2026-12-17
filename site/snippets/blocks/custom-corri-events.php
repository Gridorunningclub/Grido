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
<?php
$corriPage = $page->isHomePage() ? $site->find('corri') : null;
$cardTag = $corriPage ? 'a' : 'article';
$cardHrefAttr = $corriPage ? ' href="' . esc($corriPage->url(), 'attr') . '"' : '';
?>
<div class="block-corri-events">
  <?php if ($events->isNotEmpty()): ?>
    <?php $isSingle = $events->count() === 1; ?>
    <div class="corri-events-grid<?= $isSingle ? ' corri-events-grid--single' : '' ?>">
      <?php foreach ($events as $event): ?>
        <?php $bgImage = $event->image()->toFile(); ?>
        <<?= $cardTag ?><?= $cardHrefAttr ?> class="corri-event-card col-span-2" aria-label="<?= $event->title()->html() ?>">
          <?php if ($bgImage): ?>
            <img class="corri-event-card-bg" src="<?= $bgImage->url() ?>" alt="<?= $event->title()->html() ?>">
          <?php endif ?>
        </<?= $cardTag ?>>
      <?php endforeach ?>
    </div>
  <?php else: ?>
    <p class="corri-events-empty">Nessun evento in programma al momento.</p>
  <?php endif ?>
</div>
