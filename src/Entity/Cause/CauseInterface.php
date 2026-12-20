<?php

namespace Drupal\esn_activities_api\Entity\Cause;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\omnia\Entity\EnumBackedEntityInterface;

interface CauseInterface extends EnumBackedEntityInterface
{
    /**
     * {@inheritDoc}
     */
    public static function storage(
        EntityTypeManagerInterface|null $entityTypeManager = NULL,
    ): CauseStorageInterface;

    /**
     * Gets the Cause name.
     *
     * @return string The name of the Cause.
     */
    public function getName(): string;

    /**
     * Sets the Cause name.
     *
     * @param string $name The Cause name.
     *
     * @return $this The called Cause entity.
     */
    public function setName(string $name): self;

    /**
     * Gets the Cause hex colour code.
     *
     * @return string The hex color string (e.g., #FFFFFF).
     */
    public function getHexColor(): string;

    /**
     * Sets the Cause hex colour code.
     *
     * @param string $hexColor The hex color string.
     *
     * @return $this The called Cause entity.
     */
    public function setHexColor(string $hexColor): self;
}