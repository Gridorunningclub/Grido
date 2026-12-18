<?php

use Kirby\Cms\Pages;

return function ($site): Pages {
  $eventsParent = $site->find('risma/eventi');

  if (!$eventsParent) {
    return new Pages();
  }

  $events = $eventsParent
    ->children()
    ->listed()
    ->filterBy('intendedTemplate', 'risma-event');

  $todayStart = strtotime('today 00:00:00');

  return $events->sortBy(function ($event) use ($todayStart) {
    $dateStr = trim($event->date()->value() ?? '');
    $timeStr = trim($event->time()->value() ?? '');

    if ($dateStr === '') {
      return 999999999999;
    }

    $timestamp = strtotime($dateStr . ' ' . ($timeStr !== '' ? $timeStr : '00:00:00'));

    if ($timestamp === false) {
      return 999999999999;
    }

    if ($timestamp >= $todayStart) {
      return $timestamp;
    }

    return 100000000000 - $timestamp;
  }, SORT_ASC, SORT_NUMERIC);
};
