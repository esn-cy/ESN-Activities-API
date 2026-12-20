<?php

namespace Drupal\esn_activities_api\Entity\SDG;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\omnia\Entity\EnumBackedEntityBase;

/**
 * @ContentEntityType(
 *   id = "esn_activities_sdg",
 *   label = @Translation("ESN Activity SDG"),
 *   base_table = "esn_activities_sdg",
 *   entity_keys = {
 *     "id" = "id",
 *   },
 *   handlers = {
 *     "storage" = "Drupal\esn_activities_api\Entity\SDG\SDGStorage",
 *     "access" = "Drupal\esn_activities_api\Entity\SDG\SDGAccess",
 *   },
 *   fieldable = TRUE,
 * )
 */
#[ContentEntityType(
    id: 'esn_activities_sdg',
    label: new TranslatableMarkup('ESN Activity SDG'),
    entity_keys: [
        'id' => 'id',
    ],
    handlers: [
        'storage' => SDGStorage::class,
        'access' => SDGAccess::class,
    ],
    base_table: 'esn_activities_sdg',
)]
class SDG extends EnumBackedEntityBase implements SDGInterface
{
    protected static function getFieldEnumClass(): string
    {
        return SDGField::class;
    }

    public static function storage(
        ?EntityTypeManagerInterface $entityTypeManager = NULL,
    ): SDGStorageInterface
    {
        $storage = parent::storage($entityTypeManager);
        assert($storage instanceof SDGStorageInterface);
        return $storage;
    }

    /**
     * {@inheritDoc}
     */
    public function getName(): string
    {
        return $this->getValue(SDGField::Name);
    }

    /**
     * {@inheritDoc}
     */
    public function setName(string $name): SDGInterface
    {
        $this->setValue(SDGField::Name, $name);
        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function getGoalNumber(): string
    {
        return $this->getValue(SDGField::GoalNumber);
    }

    /**
     * {@inheritDoc}
     */
    public function setGoalNumber(string $number): SDGInterface
    {
        $this->setValue(SDGField::GoalNumber, $number);
        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function getSlug(): string
    {
        return $this->getValue(SDGField::Slug);
    }

    /**
     * {@inheritDoc}
     */
    public function setSlug(string $slug): SDGInterface
    {
        $this->setValue(SDGField::Slug, $slug);
        return $this;
    }
}