<?php

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\omnia\Entity\EnumBackedEntityBase;

/**
 * @ContentEntityType(
 *   id = "esn_activities_activity",
 *   label = @Translation("ESN Activity"),
 *   base_table = "esn_activities_activity",
 *   entity_keys = {
 *     "id" = "id",
 *   },
 *   handlers = {
 *     "storage" = "Drupal\esn_activities_api\Entity\Activity\ActivityStorage",
 *     "access" = "Drupal\esn_activities_api\Entity\Activity\ActivityAccess",
 *   },
 *   fieldable = TRUE,
 * )
 */
#[ContentEntityType(
    id: 'esn_activities_activity',
    label: new TranslatableMarkup('ESN Activity'),
    entity_keys: [
        'id' => 'id',
    ],
    handlers: [
        'storage' => ActivityStorage::class,
        'access' => ActivityAccess::class,
    ],
    base_table: 'esn_activities_activity',
)]
class Activity extends EnumBackedEntityBase implements ActivityInterface
{
    protected static function getFieldEnumClass(): string
    {
        return ActivityField::class;
    }

    public static function storage(
        ?EntityTypeManagerInterface $entityTypeManager = NULL,
    ): ActivityStorageInterface
    {
        $storage = parent::storage($entityTypeManager);
        assert($storage instanceof ActivityStorageInterface);
        return $storage;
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