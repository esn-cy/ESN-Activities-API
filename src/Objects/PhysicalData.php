<?php

namespace Drupal\esn_activities_api\Objects;

readonly class PhysicalData
{
    public function __construct(
        public string $country,
        public string $city,
        public string $postalCode,
        public string $address,
    )
    {
    }
}