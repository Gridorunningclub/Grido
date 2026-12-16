<?php

use Kirby\Cms\Structure;

return function ($site): Structure {
  return $site->libreriaRisma()->toStructure();
};
