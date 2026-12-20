<?php

namespace Drupal\esn_activities_api\Entity\Cause;

use Drupal\omnia\Entity\EnumBackedEntityStorage;

/**
 * @extends EnumBackedEntityStorage<CauseInterface>
 */
class CauseStorage extends EnumBackedEntityStorage implements CauseStorageInterface
{
    /**
     * {@inheritDoc}
     */
    public function getByName(string $name): ?CauseInterface
    {
        $cause = $this->getByUniqueField(CauseField::Name, $name);
        return $cause instanceof CauseInterface ? $cause : null;
    }
}