<?php

namespace Drupal\esn_activities_api\Entity\SDG;

use Drupal\omnia\Entity\FieldEnumInterface;

enum SDGField: string implements FieldEnumInterface
{
    case Name = 'name';
    case GoalNumber = 'goal_number';
    case Slug = 'slug';

    public function label(): string
    {
        return match ($this) {
            self::Name => 'SDG Name',
            self::GoalNumber => 'Goal Number',
            self::Slug => 'Slug',
        };
    }

    public function type(): string
    {
        return match ($this) {
            self::Name, self::Slug => 'string',
            self::GoalNumber => 'integer',
        };
    }

    public function required(): bool
    {
        return true;
    }

    public function unique(): bool
    {
        return true;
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
            self::Name, self::Slug => ['max_length' => 255],
            default => [],
        };
    }
}