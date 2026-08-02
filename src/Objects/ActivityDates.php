<?php

namespace Drupal\esn_activities_api\Objects;

readonly class ActivityDates
{
    public function __construct(
        public int $start,
        public int $end,
    )
    {
    }
}