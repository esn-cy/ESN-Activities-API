<?php

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\omnia\Entity\EnumBackedEntityBase;

/**
 * @ContentEntityType(
 * id = "esn_activities_activity",
 * label = @Translation("ESN Activity"),
 * base_table = "esn_activities_activity",
 * entity_keys = {
 *  "id" = "id",
 * },
 * handlers = {
 * "storage" = "Drupal\esn_activities_api\Entity\Activity\ActivityStorage",
 * "access" = "Drupal\esn_activities_api\Entity\Activity\ActivityAccess",
 * },
 * fieldable = TRUE,
 * )
 */
class Activity extends EnumBackedEntityBase implements ActivityInterface
{
    protected static function getFieldEnumClass(): string
    {
        return ActivityField::class;
    }

    public function getChangedTimestamp(): ?int
    {
        $datetime = $this->getDateTimeValue(ActivityField::DateModified);
        if (!empty($datetime)) {
            return $datetime->getTimestamp();
        } else {
            return null;
        }
    }

    public function getStartTimestamp(): ?int
    {
        $datetime = $this->getDateTimeValue(ActivityField::StartDate);
        if (!empty($datetime)) {
            return $datetime->getTimestamp();
        } else {
            return null;
        }
    }
}