<?php

use Kirby\Cms\Pages;

return function ($site): Pages {
  $corriPage = $site->find('corri');

  if (!$corriPage) {
    return new Pages();
  }

  $events = $corriPage
    ->children()
    ->listed()
    ->filterBy('intendedTemplate', 'corri-event');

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

    // Upcoming events (>= today): ascending timestamp so the closest event appears first
    if ($timestamp >= $todayStart) {
      return $timestamp;
    }

    // Past events (< today): placed after upcoming, most recent past first
    return 100000000000 - $timestamp;
  }, SORT_ASC, SORT_NUMERIC);
};
