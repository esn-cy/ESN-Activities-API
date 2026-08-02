<?php

declare(strict_types=1);

namespace Drupal\esn_activities_api\Objects;

readonly class ActivityDTO
{
    /**
     * @param bool $status
     * @param int $created
     * @param int $changed
     * @param int $id
     * @param string $type
     * @param string $title
     * @param CauseDTO[] $causes
     * @param string $country
     * @param ActivityDates $dates
     * @param string $description
     * @param int|null $academicYear
     * @param string $goal
     * @param array|null $onlineData
     * @param string[] $organisers
     * @param PhysicalData|null $physicalData
     * @param SpotlightImage|null $spotlightImage
     * @param string|null $registerLink
     * @param string $url
     * @param string[] $objectives
     * @param SDGDTO[] $sdgs
     * @param string[] $categories
     * @param Participants $participants
     * @param mixed|null $project
     */
    public function __construct(
        public bool            $status,
        public int             $created,
        public int             $changed,
        public int             $id,
        public string          $type,
        public string          $title,
        public array           $causes,
        public string          $country,
        public ActivityDates   $dates,
        public string          $description,
        public ?int            $academicYear = null,
        public string          $goal,
        public ?array          $onlineData = [],
        public array           $organisers,
        public ?PhysicalData   $physicalData = null,
        public ?SpotlightImage $spotlightImage = null,
        public ?string         $registerLink,
        public string          $url,
        public array           $objectives,
        public array           $sdgs,
        public array           $categories,
        public Participants    $participants,
        public mixed           $project = null,
    )
    {
    }
}