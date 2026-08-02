<?php

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\Core\Entity\EntityStorageException;
use Drupal\omnia\Entity\EnumBackedEntityStorage;

class ActivityStorage extends EnumBackedEntityStorage
{
    /**
     * @throws EntityStorageException
     */
    public function create(array $values = []): ActivityInterface
    {
        $entity = parent::create($values);

        return $entity instanceof ActivityInterface ? $entity : throw new EntityStorageException();
    }

    public function load($id): ?ActivityInterface
    {
        $entity = parent::load($id);

        return $entity instanceof ActivityInterface ? $entity : null;
    }

    /**
     * @return ActivityInterface[]
     */
    public function loadByProperties(array $values = []): array
    {
        $entities = parent::loadByProperties($values);

        return array_filter($entities, fn($entity) => $entity instanceof ActivityInterface);
    }

    /**
     * @return ActivityInterface[]
     */
    public function loadMultiple(?array $ids = null): array
    {
        $entities = parent::loadMultiple($ids);

        return array_filter($entities, fn($entity) => $entity instanceof ActivityInterface);
    }

    public function getByRemoteID(int $remoteID): ?ActivityInterface
    {
        $cause = $this->getByUniqueField(ActivityField::RemoteID, $remoteID);
        return $cause instanceof ActivityInterface ? $cause : null;
    }
}