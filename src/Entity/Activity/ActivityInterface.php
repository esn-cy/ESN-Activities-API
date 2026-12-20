<?php

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\omnia\Entity\EnumBackedEntityInterface;

interface ActivityInterface extends EnumBackedEntityInterface
{
    /**
     * {@inheritDoc}
     */
    public static function storage(
        ?EntityTypeManagerInterface $entityTypeManager = NULL,
    ): ActivityStorageInterface;

    /**
     * Gets the activity start timestamp.
     *
     * @return int|null The activity start timestamp, or `null` if undefined.
     */
    public function getStartTimestamp(): ?int;

    /**
     * Gets the activity changed timestamp.
     *
     * @return int|null
     *   The timestamp when the activity was last updated, or `null` if undefined.
     */
    public function getChangedTimestamp(): ?int;
}