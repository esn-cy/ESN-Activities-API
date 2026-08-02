<?php

namespace Drupal\esn_activities_api\Entity\Cause;

use Drupal\omnia\Entity\FieldEnumInterface;

enum CauseField: string implements FieldEnumInterface
{
    case Name = 'name';
    case HexColor = 'hex_color';

    public function label(): string
    {
        return match ($this) {
            self::Name => 'Cause Name',
            self::HexColor => 'Hex Color',
        };
    }

    public function type(): string
    {
        return match ($this) {
            self::Name, self::HexColor => 'string',
        };
    }

    public function required(): bool
    {
        return true;
    }

    public function unique(): bool
    {
        return match ($this) {
            self::Name => true,
            default => false,
        };
    }

    public function unlimitedCardinality(): bool
    {
        return false;
    }

    public function default(): mixed
    {
        return null;
    }

    public function settings(): array
    {
        return match ($this) {
            self::Name => ['max_length' => 255],
            self::HexColor => ['max_length' => 7],
        };
    }
}