<?php

namespace Drupal\esn_activities_api\Entity\SDG;

use Drupal\omnia\Entity\EnumBackedEntityStorage;

/**
 * @extends EnumBackedEntityStorage<SDGInterface>
 */
class SDGStorage extends EnumBackedEntityStorage implements SDGStorageInterface
{
    public function getByName(string $name): ?SDGInterface
    {
        $cause = $this->getByUniqueField(SDGField::Name, $name);
        return $cause instanceof SDGInterface ? $cause : null;
    }

    public function getByGoalNumber(int $number): ?SDGInterface
    {
        $cause = $this->getByUniqueField(SDGField::GoalNumber, $number);
        return $cause instanceof SDGInterface ? $cause : null;
    }
}