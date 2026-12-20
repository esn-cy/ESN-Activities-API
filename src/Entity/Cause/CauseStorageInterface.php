<?php

namespace Drupal\esn_activities_api\Entity\Cause;

use Drupal\omnia\Entity\EnumBackedEntityStorageInterface;

/**
 * @extends EnumBackedEntityStorageInterface<CauseInterface>
 */
interface CauseStorageInterface extends EnumBackedEntityStorageInterface
{
    /**
     * @param string $name
     * @return \Drupal\esn_activities_api\Entity\Cause\CauseInterface|null
     */
    public function getByName(string $name): ?CauseInterface;
}