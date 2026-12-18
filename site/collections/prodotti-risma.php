<?php

use Kirby\Cms\Pages;

return function ($site): Pages {
  $prodottiParent = $site->find('risma/prodotti');

  if (!$prodottiParent) {
    return new Pages();
  }

  return $prodottiParent
    ->children()
    ->listed()
    ->filterBy('intendedTemplate', 'risma-product');
};
