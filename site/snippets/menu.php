<?php
$menuItems = $site->menu()->toStructure();
?>
<?php if ($menuItems->isNotEmpty()): ?>
  <nav class="site-menu" aria-label="Menu principale">
    <ul>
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
