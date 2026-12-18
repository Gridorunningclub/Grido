<?php
$events = collection('corri');
$layoutMode = $block->layoutMode()->or('cards-only')->value();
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

$corriPage = $page->isHomePage() ? $site->find('corri') : null;
$cardTag = $corriPage ? 'a' : 'article';
$cardHrefAttr = $corriPage ? ' href="' . esc($corriPage->url(), 'attr') . '"' : '';
$titleSize = $block->titleSize()->isNotEmpty() ? (int) $block->titleSize()->value() : 84;
$textSize = $block->textSize()->isNotEmpty() ? (int) $block->textSize()->value() : 24;
$difficultyLevels = [
  'S' => 'Sereno',
  'N' => 'Nuvoloso',
  'T' => 'Tempesta',
];
?>
<div class="block-corri-events<?= $layoutMode === 'full-rows' ? ' block-corri-events--full' : '' ?>">
  <?php if ($events->isNotEmpty()): ?>
    <?php if ($layoutMode === 'full-rows'): ?>
      <div class="corri-events-full-list">
        <?php foreach ($events as $event): ?>
          <?php
          $bgImage = $event->cardImage()->toFile() ?? $event->images()->first();
          $hasEventPage = $event->layout()->toLayouts()->isNotEmpty();
          $rowCardTag = $hasEventPage ? 'a' : 'article';
          $rowCardHrefAttr = $hasEventPage ? ' href="' . esc($event->url(), 'attr') . '"' : '';
          $rawDate = trim($event->date()->value() ?? '');
          $parsedDate = $rawDate !== '' ? strtotime($rawDate) : false;
          $formattedDate = $parsedDate ? date('d/m/Y', $parsedDate) : $rawDate;
          $rawTime = trim($event->time()->value() ?? '');
          $formattedTime = strlen($rawTime) >= 5 ? substr($rawTime, 0, 5) : $rawTime;
          $selectedDiff = strtoupper(trim($event->difficulty()->value() ?? ''));
          $buttonText = $event->buttonText()->or('PARTECIPA')->value();
          $buttonUrl = trim($event->buttonUrl()->value() ?? '');
          ?>
          <div class="corri-events-full-row">
            <div class="corri-events-full-card col-span-2">
              <<?= $rowCardTag ?><?= $rowCardHrefAttr ?> class="corri-event-card" aria-label="<?= $event->title()->html() ?>">
                <?php if ($bgImage): ?>
                  <img class="corri-event-card-bg" src="<?= $bgImage->url() ?>" alt="<?= $event->title()->html() ?>">
                <?php endif ?>
              </<?= $rowCardTag ?>>
            </div>

            <div class="corri-events-full-details col-span-4">
              <div class="block-corri-details"<?= $selectedDiff !== '' ? ' data-selected-difficulty="' . esc($selectedDiff, 'attr') . '"' : '' ?>>
                <?php if ($event->title()->isNotEmpty()): ?>
                  <h2 class="corri-detail-item corri-detail-item--title corri-detail-item--medium corri-detail-item--color-black corri-detail-item--bg-none" style="font-size: <?= $titleSize ?>px;">
                    <?= $event->title()->html() ?>
                  </h2>
                <?php endif ?>

                <?php if ($formattedDate !== ''): ?>
                  <p class="corri-detail-item corri-detail-item--date corri-detail-item--medium corri-detail-item--color-black corri-detail-item--bg-none" style="font-size: <?= $textSize ?>px;">
                    <?= esc($formattedDate) ?>
                  </p>
                <?php endif ?>

                <?php if ($event->groupSize()->isNotEmpty()): ?>
                  <p class="corri-detail-item corri-detail-item--group-size corri-detail-item--medium corri-detail-item--color-black corri-detail-item--bg-none" style="font-size: <?= $textSize ?>px;">
                    <?= $event->groupSize()->html() ?>
                  </p>
                <?php endif ?>

                <div class="corri-detail-difficulties" aria-label="Livelli di difficoltà">
                  <?php foreach ($difficultyLevels as $code => $label): ?>
                    <?php $isSelected = $code === $selectedDiff; ?>
                    <span
                      class="corri-difficulty-circle<?= $isSelected ? ' is-selected' : '' ?>"
                      aria-label="Difficoltà <?= esc($label, 'attr') ?> (<?= esc($code, 'attr') ?>)"
                      title="<?= esc($label, 'attr') ?>"
                    ><?= esc($code) ?></span>
                  <?php endforeach ?>
                </div>

                <?php if ($event->description()->isNotEmpty()): ?>
                  <div class="corri-detail-item corri-detail-item--description corri-detail-item--medium corri-detail-item--color-black corri-detail-item--bg-none" style="font-size: <?= $textSize ?>px;">
                    <?= $event->description() ?>
                  </div>
                <?php endif ?>

                <?php if ($formattedTime !== ''): ?>
                  <p class="corri-detail-item corri-detail-item--time corri-detail-item--medium corri-detail-item--color-black corri-detail-item--bg-none" style="font-size: <?= $textSize ?>px;">
                    <?= esc($formattedTime) ?>
                  </p>
                <?php endif ?>

                <?php if ($event->location()->isNotEmpty()): ?>
                  <p class="corri-detail-item corri-detail-item--location corri-detail-item--medium corri-detail-item--color-black corri-detail-item--bg-none" style="font-size: <?= $textSize ?>px;">
                    <?= $event->location()->html() ?>
                  </p>
                <?php endif ?>

                <?php if ($buttonText !== ''): ?>
                  <?php if ($buttonUrl !== ''): ?>
                    <a
                      href="<?= esc($buttonUrl, 'attr') ?>"
                      class="corri-detail-cta block-text block-text--bold block-text--box block-text--box-green-black block-text--has-arrow block-text--link"
                      style="font-size: 20px;"
                      target="_blank"
                      rel="noopener noreferrer"
                    >
                      <span class="block-text-content"><?= esc($buttonText) ?></span>
                      <span class="cta-arrow" aria-hidden="true"></span>
                    </a>
                  <?php else: ?>
                    <div class="corri-detail-cta-wrap" data-partecipa-wrap>
                      <button
                        type="button"
                        class="corri-detail-cta block-text block-text--bold block-text--box block-text--box-green-black block-text--has-arrow block-text--link corri-detail-cta--button"
                        style="font-size: 20px;"
                        data-partecipa-open
                        aria-expanded="false"
                      >
                        <span class="block-text-content"><?= esc($buttonText) ?></span>
                        <span class="cta-arrow" aria-hidden="true"></span>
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
            </div>
          </div>
        <?php endforeach ?>
      </div>
    <?php else: ?>
      <?php $isSingle = $events->count() === 1; ?>
      <div class="corri-events-grid<?= $isSingle ? ' corri-events-grid--single' : '' ?>">
        <?php foreach ($events as $event): ?>
          <?php $bgImage = $event->cardImage()->toFile() ?? $event->images()->first(); ?>
          <<?= $cardTag ?><?= $cardHrefAttr ?> class="corri-event-card col-span-2" aria-label="<?= $event->title()->html() ?>">
            <?php if ($bgImage): ?>
              <img class="corri-event-card-bg" src="<?= $bgImage->url() ?>" alt="<?= $event->title()->html() ?>">
            <?php endif ?>
          </<?= $cardTag ?>>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  <?php else: ?>
    <p class="corri-events-empty">Nessun evento in programma al momento.</p>
  <?php endif ?>
</div>
