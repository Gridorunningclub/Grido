<?php

use Kirby\Cms\Pages;

return function ($site): Pages {
  $libreriaParent = $site->find('risma/libreria');

  if (!$libreriaParent) {
    return new Pages();
  }

  return $libreriaParent
    ->children()
    ->listed()
    ->filterBy('intendedTemplate', 'risma-book');
};
