<?php

namespace Drupal\esn_activities_api\Service;

use Drupal\Component\Plugin\Exception\InvalidPluginDefinitionException;
use Drupal\Component\Plugin\Exception\PluginNotFoundException;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\EntityStorageException;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\esn_activities_api\Entity\Activity\ActivityField;
use Drupal\esn_activities_api\Entity\Activity\ActivityInterface;
use Drupal\esn_activities_api\Entity\Activity\ActivityStorage;
use Drupal\esn_activities_api\Entity\Cause\CauseStorage;
use Drupal\esn_activities_api\Entity\SDG\SDGStorage;
use Drupal\esn_activities_api\Objects\ActivityDTO;
use Drupal\esn_activities_api\Objects\CauseDTO;
use Drupal\esn_activities_api\Objects\SDGDTO;
use Exception;

class ActivityImporterService
{
    protected ActivityStorage $activityStorage;
    protected CauseStorage $causeStorage;
    protected SDGStorage $sdgStorage;
    protected LoggerChannelInterface $logger;

    /**
     * @throws InvalidPluginDefinitionException
     * @throws PluginNotFoundException
     */
    public function __construct(
        EntityTypeManagerInterface    $entityTypeManager,
        LoggerChannelFactoryInterface $loggerFactory
    )
    {
        /** @var ActivityStorage $activityStorage */
        $activityStorage = $entityTypeManager->getStorage('esn_activities_activity');

        /** @var CauseStorage $causeStorage */
        $causeStorage = $entityTypeManager->getStorage('esn_activities_cause');

        /** @var SDGStorage $sdgStorage */
        $sdgStorage = $entityTypeManager->getStorage('esn_activities_sdg');

        $this->activityStorage = $activityStorage;
        $this->causeStorage = $causeStorage;
        $this->sdgStorage = $sdgStorage;
        $this->logger = $loggerFactory->get('esn_activities_api');
    }

    /**
     * Imports a list of activities from the API into local Drupal entities.
     *
     * Iterates over the provided ActivityDTO objects, creates or updates the corresponding local activity entity, and
     * populates all fields including nested taxonomies (Causes and SDGs).
     *
     * @param ActivityDTO[] $activities An array of Activity Data Transfer Objects fetched from the API.
     *
     * @throws EntityStorageException Thrown if an error occurs while saving the entity.
     */
    public function importActivities(array $activities): void
    {
        foreach ($activities as $activityData) {
            $activity = $this->activityStorage->getByRemoteID($activityData->id);

            if (!empty($activity) && $activity->getChangedTimestamp() >= $activityData->changed) {
                continue;
            }

            if (empty($activity)) {
                $activity = $this->activityStorage->create();
                $activity->setValue(ActivityField::RemoteID, $activityData->id);
            }

            $activity->setValue(ActivityField::Status, $activityData->status);
            $activity->setValue(ActivityField::Title, $activityData->title);
            $activity->setValue(ActivityField::Type, $activityData->type);
            $activity->setValue(ActivityField::Description, $activityData->description);
            $activity->setValue(ActivityField::Goal, $activityData->goal);
            $activity->setValue(ActivityField::Country, $activityData->country);
            $activity->setValue(ActivityField::AcademicYear, $activityData->academicYear);

            $activity->setValue(ActivityField::RegistrationLink,
                $activityData->registerLink ? ['uri' => $activityData->registerLink] : null
            );
            $activity->setValue(ActivityField::URL,
                $activityData->url ? ['uri' => $activityData->url] : null
            );

            $createdDate = DrupalDateTime::createFromTimestamp($activityData->created);
            $modifiedDate = DrupalDateTime::createFromTimestamp($activityData->changed);
            $startDate = DrupalDateTime::createFromTimestamp($activityData->dates->start);
            $endDate = DrupalDateTime::createFromTimestamp($activityData->dates->end);
            $activity->setValue(ActivityField::DateCreated, $createdDate->format('Y-m-d\TH:i:s'));
            $activity->setValue(ActivityField::DateModified, $modifiedDate->format('Y-m-d\TH:i:s'));
            $activity->setValue(ActivityField::StartDate, $startDate->format('Y-m-d\TH:i:s'));
            $activity->setValue(ActivityField::EndDate, $endDate->format('Y-m-d\TH:i:s'));

            if ($activityData->participants) {
                $activity->setValue(ActivityField::LocalParticipants, $activityData->participants->local);
                $activity->setValue(ActivityField::InternationalParticipants, $activityData->participants->international);
                $activity->setValue(ActivityField::CoordinatorParticipants, $activityData->participants->coordinators);
            }

            if ($activityData->physicalData) {
                $activity->setValue(ActivityField::City, $activityData->physicalData->city);
                $activity->setValue(ActivityField::PostalCode, $activityData->physicalData->postalCode);
                $activity->setValue(ActivityField::Address, $activityData->physicalData->address);
            } else {
                $activity->setValue(ActivityField::City, null);
                $activity->setValue(ActivityField::PostalCode, null);
                $activity->setValue(ActivityField::Address, null);
            }

            if ($activityData->spotlightImage && !empty($activityData->spotlightImage->url)) {
                $activity->setValue(ActivityField::ImageURL,
                    $activityData->spotlightImage->url ? ['uri' => $activityData->spotlightImage->url] : null
                );
            } else {
                $activity->setValue(ActivityField::ImageURL, null);
            }

            $activity->set(ActivityField::Organisers->value, $activityData->organisers);
            $activity->set(ActivityField::Categories->value, $activityData->categories);
            $activity->set(ActivityField::Objectives->value, $activityData->objectives);

            $activity->setValue(ActivityField::MainCause, null);
            if (!empty($activityData->causes)) {
                $causeIDs = $this->importCauses($activityData->causes, $activity);
                $activity->setValue(ActivityField::Causes, $causeIDs);
            } else {
                $activity->setValue(ActivityField::Causes, []);
            }

            if (!empty($activityData->sdgs)) {
                $sdgIDs = $this->importSDGs($activityData->sdgs);
                $activity->setValue(ActivityField::SDGs, $sdgIDs);
            } else {
                $activity->setValue(ActivityField::SDGs, []);
            }

            try {
                $activity->save();
            } catch (Exception $e) {
                $this->logger->error('Failed to save activity @id: @message', [
                    '@id' => $activityData->id,
                    '@message' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Maps and imports an array of CauseDTOs into local Cause entities.
     *
     * @param CauseDTO[] $causes An array of Cause Data Transfer Objects.
     * @param ActivityInterface $activity The parent Activity entity to attach the main cause to.
     *
     * @return int[] An array of created or loaded Cause entity IDs.
     *
     * @throws EntityStorageException
     */
    public function importCauses(array $causes, ActivityInterface $activity): array
    {
        $causeIDs = [];
        foreach ($causes as $causeData) {
            $cause = $this->causeStorage->getByName($causeData->name);

            if (empty($cause)) {
                $cause = $this->causeStorage->create();

                $cause->setName($causeData->name);
                $cause->setHexColor($causeData->css);

                try {
                    $cause->save();
                } catch (Exception $e) {
                    $this->logger->error('Failed to save cause @name: @message', [
                        '@name' => $causeData->name,
                        '@message' => $e->getMessage(),
                    ]);
                    continue;
                }
            }

            $causeIDs[] = $cause->id();
            if ($causeData->isMainCause) {
                $activity->setValue(ActivityField::MainCause, $cause->id());
            }
        }
        return $causeIDs;
    }

    /**
     * Maps and imports an array of SDGDTOs into local SDG entities.
     *
     * @param SDGDTO[] $sdgs An array of SDG Data Transfer Objects.
     *
     * @return int[] An array of created or loaded SDG entity IDs.
     *
     * @throws EntityStorageException
     */
    public function importSDGs(array $sdgs): array
    {
        $sdgIDs = [];
        foreach ($sdgs as $sdgData) {
            $sdg = $this->sdgStorage->getByGoalNumber($sdgData->goal);

            if (empty($sdg)) {
                $sdg = $this->sdgStorage->create();

                $sdg->setName($sdgData->name);
                $sdg->setGoalNumber($sdgData->goal);
                $sdg->setSlug($sdgData->slug);

                try {
                    $sdg->save();
                } catch (Exception $e) {
                    $this->logger->error('Failed to save SDG @goal: @message', [
                        '@goal' => $sdgData->goal,
                        '@message' => $e->getMessage(),
                    ]);
                    continue;
                }
            }

            $sdgIDs[] = $sdg->id();
        }
        return $sdgIDs;
    }
}