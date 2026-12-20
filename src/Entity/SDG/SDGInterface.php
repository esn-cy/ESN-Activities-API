<?php

namespace Drupal\esn_activities_api\Entity\SDG;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\omnia\Entity\EnumBackedEntityInterface;

interface SDGInterface extends EnumBackedEntityInterface
{
    /**
     * {@inheritDoc}
     */
    public static function storage(
        ?EntityTypeManagerInterface $entityTypeManager = NULL,
    ): SDGStorageInterface;

    /**
     * Gets the SDG name.
     *
     * @return string The name of the SDG.
     */
    public function getName(): string;

    /**
     * Sets the SDG name.
     *
     * @param string $name The SDG name.
     *
     * @return $this The called SDG entity.
     */
    public function setName(string $name): self;

    /**
     * Gets the SDG goal number.
     *
     * @return string The official goal number of the SDG.
     */
    public function getGoalNumber(): string;

    /**
     * Sets the SDG goal number.
     *
     * @param string $number The SDG goal number.
     *
     * @return $this The called SDG entity.
     */
    public function setGoalNumber(string $number): self;

    /**
     * Gets the SDG slug.
     *
     * @return string The unique slug identifier for the SDG.
     */
    public function getSlug(): string;

    /**
     * Sets the SDG slug.
     *
     * @param string $slug The unique slug identifier.
     *
     * @return $this The called SDG entity.
     */
    public function setSlug(string $slug): self;
}