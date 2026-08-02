<?php

namespace Drupal\esn_activities_api\Objects;

readonly class SpotlightImage
{
    public function __construct(
        public string $url,
        public int    $height,
        public int    $width,
    )
    {
    }
}