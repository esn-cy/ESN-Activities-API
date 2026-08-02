<?php

namespace Drupal\esn_activities_api\Entity\Activity;

use Drupal\omnia\Entity\FieldEnumInterface;

enum ActivityField: string implements FieldEnumInterface
{
    case RemoteID = 'remote_id';
    case Status = 'status';
    case Title = 'title';
    case Type = 'type';
    case Description = 'description';
    case Goal = 'goal';
    case Country = 'country';
    case AcademicYear = 'academic_year';
    case Organisers = 'organisers';
    case Causes = 'causes';
    case MainCause = 'main_cause';
    case Categories = 'categories';
    case SDGs = 'sdgs';
    case Objectives = 'objectives';
    case City = 'city';
    case PostalCode = 'postal_code';
    case Address = 'address';
    case StartDate = 'start_date';
    case EndDate = 'end_date';
    case RegistrationLink = 'register_link';
    case URL = 'url';
    case ImageURL = 'image_url';
    case LocalParticipants = 'local_participants';
    case InternationalParticipants = 'international_participants';
    case CoordinatorParticipants = 'coordinator_participants';
    case DateCreated = 'date_created';
    case DateModified = 'date_modified';

    public function label(): string
    {
        return match ($this) {
            self::RemoteID => 'Remote API ID',
            self::Status => 'Activity Status',
            self::Title => 'Title',
            self::Type => 'Activity Type',
            self::Description => 'Description',
            self::Goal => 'Goal',
            self::Country => 'Country Code',
            self::AcademicYear => 'Academic Year',
            self::Organisers => 'Organisers',
            self::Causes => 'Causes',
            self::MainCause => 'Main Cause',
            self::Categories => 'Categories',
            self::SDGs => 'SDGs',
            self::Objectives => 'Objectives',
            self::City => 'City',
            self::PostalCode => 'Postal Code',
            self::Address => 'Address',
            self::StartDate => 'Start Date',
            self::EndDate => 'End Date',
            self::RegistrationLink => 'Registration Link',
            self::URL => 'Canonical URL',
            self::ImageURL => 'Spotlight Image URL',
            self::LocalParticipants => 'Local Participants',
            self::InternationalParticipants => 'International Participants',
            self::CoordinatorParticipants => 'Coordinator Participants',
            self::DateCreated => 'Date Created',
            self::DateModified => 'Date Modified',
        };
    }

    public function type(): string
    {
        return match ($this) {
            self::RemoteID, self::AcademicYear, self::LocalParticipants, self::InternationalParticipants, self::CoordinatorParticipants => 'integer',
            self::Status => 'boolean',
            self::Title, self::Type, self::Country, self::Organisers, self::Categories, self::Objectives, self::City, self::PostalCode, self::Address => 'string',
            self::Causes, self::SDGs, self::MainCause => 'entity_reference',
            self::Description, self::Goal => 'text_long',
            self::StartDate, self::EndDate, self::DateCreated, self::DateModified => 'datetime',
            self::RegistrationLink, self::URL, self::ImageURL => 'link',
        };
    }

    public function required(): bool
    {
        return match ($this) {
            self::RemoteID, self::Title, self::StartDate, self::EndDate, self::URL => true,
            default => false,
        };
    }

    public function unique(): bool
    {
        return match ($this) {
            self::RemoteID => true,
            default => false,
        };
    }

    public function unlimitedCardinality(): bool
    {
        return match ($this) {
            self::Organisers, self::Causes, self::Categories, self::SDGs, self::Objectives => true,
            default => false,
        };
    }

    public function default(): mixed
    {
        return match ($this) {
            self::Status => true,
            self::LocalParticipants, self::InternationalParticipants, self::CoordinatorParticipants => 0,
            default => null,
        };
    }

    public function settings(): array
    {
        return match ($this) {
            self::Title, self::City, self::PostalCode, self::Address => ['max_length' => 255],
            self::Type, self::Country => ['max_length' => 50],
            self::URL, self::RegistrationLink, self::ImageURL => ['link_type' => 16],
            self::Causes, self::MainCause => ['target_type' => 'esn_activities_cause'],
            self::SDGs => ['target_type' => 'esn_activities_sdg'],
            default => [],
        };
    }
}