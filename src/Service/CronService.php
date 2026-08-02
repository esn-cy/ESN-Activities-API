<?php

namespace Drupal\esn_activities_api\Service;

use DateInterval;
use Drupal\Component\Plugin\Exception\InvalidPluginDefinitionException;
use Drupal\Component\Plugin\Exception\PluginNotFoundException;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\Core\Queue\QueueFactory;
use Drupal\Core\State\StateInterface;
use Drupal\esn_accounts_api\Entity\Organisation;
use Drupal\esn_activities_api\Config\ActivitiesSettings;
use Drupal\omnia\Config\OmniaSettings;
use Exception;

class CronService
{
    protected QueueFactory $queueFactory;
    protected StateInterface $state;
    protected OmniaSettings $omniaSettings;
    protected ActivitiesSettings $activitiesSettings;
    protected EntityStorageInterface $organisationStorage;
    protected LoggerChannelInterface $logger;

    /**
     * @throws InvalidPluginDefinitionException
     * @throws PluginNotFoundException
     */
    public function __construct(
        QueueFactory                  $queueFactory,
        StateInterface                $state,
        ConfigFactoryInterface        $configFactory,
        EntityTypeManagerInterface    $entityTypeManager,
        LoggerChannelFactoryInterface $loggerFactory,
    )
    {
        $this->queueFactory = $queueFactory;
        $this->state = $state;
        $this->omniaSettings = new OmniaSettings($configFactory);
        $this->activitiesSettings = new ActivitiesSettings($configFactory);
        $this->organisationStorage = $entityTypeManager->getStorage('esn_organisation');
        $this->logger = $loggerFactory->get('esn_activities_api');
    }

    /**
     * Executes the background synchronization logic.
     *
     * Determines whether a Fast Sync or Full Sync is required based on the configured intervals and the last
     * successful full sync timestamp, then queues the first page.
     *
     * @param bool $manual If true, bypasses the "Sync Enabled" configuration check to force execution.
     *
     * @throws InvalidPluginDefinitionException
     * @throws PluginNotFoundException
     * @throws Exception
     */
    function execute(bool $manual = false): void
    {
        if (!$manual && !$this->activitiesSettings->getSyncEnabled()) {
            return;
        }

        if (!$this->activitiesSettings->getGlobalMode()) {
            /** @var Organisation $nationalOrganisation */
            $nationalOrganisation = $this->organisationStorage->load($this->omniaSettings->getNationalOrganisationID());
            if (empty($nationalOrganisation)) {
                $this->logger->error('Activities sync aborted: National Organisation ID not found.');
                return;
            }

            $countryCode = $nationalOrganisation->getCountryCode();
        } else {
            $countryCode = '';
        }

        $apiKey = $this->activitiesSettings->getApiKey();
        if (empty($apiKey)) {
            $this->logger->error('Activities sync aborted: API Key is not configured.');
            return;
        }

        $lastFullSync = $this->state->get('esn_activities_api.last_full_sync', 0);

        $now = new DrupalDateTime();
        $fastSyncCutoff = (clone $now)->sub(new DateInterval($this->activitiesSettings->getStartTimeInterval()))->getTimestamp();
        $fullSyncCutoff = (clone $now)->sub(new DateInterval($this->activitiesSettings->getFullSyncInterval()))->getTimestamp();

        $queue = $this->queueFactory->get('esn_activities_api_sync');

        if ($lastFullSync < $fullSyncCutoff) {
            $queue->createItem([
                'apiKey' => $apiKey,
                'page' => 0,
                'countryCode' => $countryCode,
                'intervalTimestamp' => 0,
                'isFullSync' => true,
            ]);
            $this->state->set('esn_activities_api.last_full_sync', time());
        } else {
            $queue->createItem([
                'apiKey' => $apiKey,
                'page' => 0,
                'countryCode' => $countryCode,
                'intervalTimestamp' => $fastSyncCutoff,
                'isFullSync' => false,
            ]);
        }
    }
}