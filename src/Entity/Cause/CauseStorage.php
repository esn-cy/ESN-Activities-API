<?php

namespace Drupal\esn_activities_api\Entity\Cause;

use Drupal\Core\Entity\EntityStorageException;
use Drupal\omnia\Entity\EnumBackedEntityStorage;

class CauseStorage extends EnumBackedEntityStorage
{
    /**
     * @throws EntityStorageException
     */
    public function create(array $values = []): CauseInterface
    {
        $entity = parent::create($values);

        return $entity instanceof CauseInterface ? $entity : throw new EntityStorageException();
    }

    public function load($id): ?CauseInterface
    {
        $entity = parent::load($id);

        return $entity instanceof CauseInterface ? $entity : null;
    }

    /**
     * @return CauseInterface[]
     */
    public function loadByProperties(array $values = []): array
    {
        $entities = parent::loadByProperties($values);

        return array_filter($entities, fn($entity) => $entity instanceof CauseInterface);
    }

    /**
     * @return CauseInterface[]
     */
    public function loadMultiple(?array $ids = null): array
    {
        $entities = parent::loadMultiple($ids);

        return array_filter($entities, fn($entity) => $entity instanceof CauseInterface);
    }

    public function getByName(string $name): ?CauseInterface
    {
        $cause = $this->getByUniqueField(CauseField::Name, $name);
        return $cause instanceof CauseInterface ? $cause : null;
    }
}