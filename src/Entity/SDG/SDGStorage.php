<?php

namespace Drupal\esn_activities_api\Entity\SDG;

use Drupal\Core\Entity\EntityStorageException;
use Drupal\omnia\Entity\EnumBackedEntityStorage;

class SDGStorage extends EnumBackedEntityStorage
{
    /**
     * @throws EntityStorageException
     */
    public function create(array $values = []): SDGInterface
    {
        $entity = parent::create($values);

        return $entity instanceof SDGInterface ? $entity : throw new EntityStorageException();
    }

    public function load($id): ?SDGInterface
    {
        $entity = parent::load($id);

        return $entity instanceof SDGInterface ? $entity : null;
    }

    /**
     * @return SDGInterface[]
     */
    public function loadByProperties(array $values = []): array
    {
        $entities = parent::loadByProperties($values);

        return array_filter($entities, fn($entity) => $entity instanceof SDGInterface);
    }

    /**
     * @return SDGInterface[]
     */
    public function loadMultiple(?array $ids = null): array
    {
        $entities = parent::loadMultiple($ids);

        return array_filter($entities, fn($entity) => $entity instanceof SDGInterface);
    }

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