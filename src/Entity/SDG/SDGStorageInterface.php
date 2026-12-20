<?php

namespace Drupal\esn_activities_api\Entity\SDG;

use Drupal\omnia\Entity\EnumBackedEntityStorageInterface;

/**
 * @extends EnumBackedEntityStorageInterface<SDGInterface>
 */
interface SDGStorageInterface extends EnumBackedEntityStorageInterface
{
    public function getByName(string $name): ?SDGInterface;

    public function getByGoalNumber(int $number): ?SDGInterface;
}