<?php

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\omnia\Entity\EnumBackedEntityStorage;

/**
 * @extends EnumBackedEntityStorage<ActivityInterface>
 */
class ActivityStorage extends EnumBackedEntityStorage implements ActivityStorageInterface
{
    /**
     * {@inheritDoc}
     */
    public function getByRemoteID(int $remoteID): ?ActivityInterface
    {
        return $this->getByUniqueField(ActivityField::RemoteID, $remoteID);
    }
}