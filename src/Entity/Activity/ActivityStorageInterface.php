<?php

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\omnia\Entity\EnumBackedEntityStorageInterface;

/**
 * @extends EnumBackedEntityStorageInterface<ActivityInterface>
 */
interface ActivityStorageInterface extends EnumBackedEntityStorageInterface
{
    /**
     * @param int $remoteID
     * @return \Drupal\esn_activities_api\Entity\Activity\ActivityInterface|null
     */
    public function getByRemoteID(int $remoteID): ?ActivityInterface;
}