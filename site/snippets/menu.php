<?php
$menuItems = $site->menu()->toStructure();
?>
<?php if ($menuItems->isNotEmpty()): ?>
  <nav class="site-menu" aria-label="Menu principale" data-site-menu>
    <button
      type="button"
      class="site-menu-toggle"
      data-mobile-menu-toggle
      aria-expanded="false"
      aria-controls="site-menu-list"
    >
      <span class="site-menu-toggle-label" data-mobile-menu-label>MENU</span>
    </button>
    <ul id="site-menu-list" data-mobile-menu-list>
      <?php foreach ($menuItems as $item): ?>
        <?php if ($linkedPage = $item->page()->toPage()): ?>
          <li>
            <a href="<?= $linkedPage->url() ?>"<?= $linkedPage->isOpen() ? ' aria-current="page"' : '' ?>>
              <?= $item->label()->or($linkedPage->title())->html() ?>
            </a>
          </li>
        <?php endif ?>
      <?php endforeach ?>
    </ul>
  </nav>
<?php endif ?>
