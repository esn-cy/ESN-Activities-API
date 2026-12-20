<?php

namespace Drupal\esn_activities_api\Entity\Cause;

use Drupal\Core\Entity\Attribute\ContentEntityType;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\omnia\Entity\EnumBackedEntityBase;

/**
 * @ContentEntityType(
 *   id = "esn_activities_cause",
 *   label = @Translation("ESN Activity Cause"),
 *   base_table = "esn_activities_cause",
 *   entity_keys = {
 *     "id" = "id",
 *   },
 *   handlers = {
 *     "storage" = "Drupal\esn_activities_api\Entity\Cause\CauseStorage",
 *     "access" = "Drupal\esn_activities_api\Entity\Cause\CauseAccess",
 *   },
 *   fieldable = TRUE,
 * )
 */
#[ContentEntityType(
    id: 'esn_activities_cause',
    label: new TranslatableMarkup('ESN Activity Cause'),
    entity_keys: [
        'id' => 'id',
    ],
    handlers: [
        'storage' => CauseStorage::class,
        'access' => CauseAccess::class,
    ],
    base_table: 'esn_activities_cause',
)]
class Cause extends EnumBackedEntityBase implements CauseInterface
{
    protected static function getFieldEnumClass(): string
    {
        return CauseField::class;
    }

    public static function storage(
        EntityTypeManagerInterface|null $entityTypeManager = NULL,
    ): CauseStorageInterface
    {
        $storage = parent::storage($entityTypeManager);
        assert($storage instanceof CauseStorageInterface);
        return $storage;
    }

    /**
     * {@inheritDoc}
     */
    public function getName(): string
    {
        return $this->getValue(CauseField::Name);
    }

    /**
     * {@inheritDoc}
     */
    public function setName(string $name): self
    {
        $this->setValue(CauseField::Name, $name);
        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function getHexColor(): string
    {
        return $this->getValue(CauseField::HexColor);
    }

    /**
     * {@inheritDoc}
     */
    public function setHexColor(string $hexColor): self
    {
        if (strlen($hexColor) == 6 && !str_starts_with($hexColor, '#')) {
            $hexColor = '#' . $hexColor;
        }

        $this->setValue(CauseField::HexColor, $hexColor);
        return $this;
    }
}