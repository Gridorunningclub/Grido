<header class="site-header grid">
  <?php if (!empty($backLink)): ?>
    <a class="product-detail-back" href="<?= $backLink['url'] ?>" aria-label="<?= html($backLink['label']) ?>">
      <span class="cta-arrow cta-arrow--left" aria-hidden="true"></span>
    </a>
  <?php endif ?>
  <?php if (!empty($sideButtons)): ?>
    <div class="risma-side-buttons">
      <?php foreach ($sideButtons as $btn): ?>
        <?php if (!empty($btn['url'])): ?>
          <a
            class="risma-side-button<?= !empty($btn['arrow']) ? ' block-text--has-arrow' : '' ?><?= !empty($btn['active']) ? ' is-active' : '' ?>"
            href="<?= esc($btn['url'], 'attr') ?>"
            <?= !empty($btn['active']) ? 'aria-current="page"' : '' ?>
          >
            <span class="block-text-content"><?= html($btn['label']) ?></span>
            <?php if (!empty($btn['arrow'])): ?>
              <span class="cta-arrow" aria-hidden="true"></span>
            <?php endif ?>
          </a>
        <?php else: ?>
          <span class="risma-side-button<?= !empty($btn['arrow']) ? ' block-text--has-arrow' : '' ?>">
            <span class="block-text-content"><?= html($btn['label']) ?></span>
            <?php if (!empty($btn['arrow'])): ?>
              <span class="cta-arrow" aria-hidden="true"></span>
            <?php endif ?>
          </span>
        <?php endif ?>
      <?php endforeach ?>
    </div>
  <?php endif ?>
  <?php snippet('menu') ?>
</header>

<?php if (empty($hasHero) && ($logo = $site->logo()->toFile())): ?>
  <a class="site-logo-docked site-logo-docked--diff" href="<?= $site->url() ?>" aria-label="<?= $site->title()->html() ?>">
    <img src="<?= $logo->url() ?>" alt="<?= $site->title()->html() ?>">
  </a>
  <div class="site-logo-docked site-logo-docked--tint" aria-hidden="true">
    <img src="<?= $logo->url() ?>" alt="">
  </div>
<?php endif ?>
