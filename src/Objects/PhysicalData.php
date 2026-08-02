<?php

namespace Drupal\esn_activities_api\Objects;

readonly class PhysicalData
{
    public function __construct(
        public ?string $country = null,
        public ?string $city = null,
        public ?string $postalCode = null,
        public ?string $address = null,
    )
    {
    }
}