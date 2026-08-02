<?php

namespace Drupal\esn_activities_api\Objects;

readonly class CauseDTO
{
    public function __construct(
        public string $name,
        public bool   $isMainCause,
        public string $css,
    )
    {
    }
}