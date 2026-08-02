<?php

namespace Drupal\esn_activities_api\Objects;

readonly class Participants
{
    public function __construct(
        public int $local,
        public int $international,
        public int $coordinators,
    )
    {
    }
}