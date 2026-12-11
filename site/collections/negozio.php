<?php

use Kirby\Cms\Pages;

return function ($site): Pages {
  $shopPage = $site->find('negozio');

  if (!$shopPage) {
    return new Pages();
  }

  return $shopPage
    ->children()
    ->listed()
    ->filterBy('intendedTemplate', 'product')
    ->shuffle();
};
