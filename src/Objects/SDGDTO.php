<?php

namespace Drupal\esn_activities_api\Objects;

readonly class SDGDTO
{
    public function __construct(
        public int    $goal,
        public string $slug,
        public string $name,
    )
    {
    }
}