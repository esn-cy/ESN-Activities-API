<?php

namespace Drupal\esn_activities_api\Plugin\QueueWorker;

use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Queue\QueueFactory;
use Drupal\Core\Queue\QueueWorkerBase;
use Drupal\esn_activities_api\Service\ActivityImporterService;
use Drupal\esn_activities_api\Service\EndpointService;
use Exception;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Processes API Sync tasks.
 *
 * @QueueWorker(
 *   id = "esn_activities_api_sync",
 *   title = @Translation("ESN Activities API Sync"),
 *   cron = {"time" = 60}
 * )
 */
class SyncWorker extends QueueWorkerBase implements ContainerFactoryPluginInterface
{
    protected EndpointService $endpointService;
    protected ActivityImporterService $activityImporter;
    protected QueueFactory $queueFactory;
    protected LoggerChannelInterface $logger;

    public function __construct(
        array                         $configuration, $plugin_id, $plugin_definition,
        EndpointService               $endpointService,
        ActivityImporterService       $activityImporter,
        QueueFactory                  $queueFactory,
        LoggerChannelFactoryInterface $loggerFactory,
    )
    {
        parent::__construct($configuration, $plugin_id, $plugin_definition);
        $this->endpointService = $endpointService;
        $this->activityImporter = $activityImporter;
        $this->queueFactory = $queueFactory;
        $this->logger = $loggerFactory->get('esn_activities_api');
    }

    public static function create(
        ContainerInterface $container,
        array              $configuration, $plugin_id, $plugin_definition
    ): self
    {
        /** @var EndpointService $endpointService */
        $endpointService = $container->get('esn_activities_api.endpoint_service');

        /** @var ActivityImporterService $activityImporter */
        $activityImporter = $container->get('esn_activities_api.activity_importer_service');

        /** @var QueueFactory $queueFactory */
        $queueFactory = $container->get('queue');

        /** @var LoggerChannelFactoryInterface $loggerFactory */
        $loggerFactory = $container->get('logger.factory');

        return new static(
            $configuration,
            $plugin_id,
            $plugin_definition,
            $endpointService,
            $activityImporter,
            $queueFactory,
            $loggerFactory,
        );
    }

    /**
     * Processes a single page of activities from the synchronization queue.
     *
     * Fetches the activities from the EndpointService, filters them based on the cutoff timestamp (if performing a
     * fast sync), passes them to the ActivityImporterService, and dynamically queues the next page if necessary.
     *
     * @param mixed $data An associative array containing the queue payload:
     *   - `apiKey`: The API key for the request.
     *   - `page`: The current pagination page (0-indexed).
     *   - `countryCode`: The country code filter (if any).
     *   - `intervalTimestamp`: The cutoff timestamp for Fast Sync.
     *   - `isFullSync`: Boolean indicating if this is a Full Sync.
     *
     * @throws Exception Thrown if the API fetch fails or parsing errors occur.
     */
    public function processItem(mixed $data): void
    {
        $apiKey = $data['apiKey'] ?? '';
        $page = $data['page'] ?? 0;
        $countryCode = $data['countryCode'] ?? '';
        $intervalTimestamp = $data['intervalTimestamp'] ?? 0;
        $isFullSync = $data['isFullSync'] ?? false;

        $this->endpointService->setApiKey($apiKey);

        $activities = $this->endpointService->fetchActivities($page, $countryCode, $isFullSync);

        if ($activities === null) {
            throw new Exception('There was an error retrieving activities.');
        }

        if (empty($activities)) {
            $this->logger->info('Sync finished: No more activities found (ended at page @page).', [
                '@page' => $page,
            ]);
            return;
        }

        $lastActivity = end($activities);
        if (!$isFullSync && $intervalTimestamp > 0) {
            $activities = array_filter($activities, function ($activity) use ($intervalTimestamp) {
                return $activity->dates->start >= $intervalTimestamp;
            });
        }

        $this->activityImporter->importActivities($activities);

        $shouldQueueNextPage = false;
        if ($isFullSync) {
            $shouldQueueNextPage = true;
        } else {
            if ($lastActivity && $lastActivity->dates->start >= $intervalTimestamp) {
                $shouldQueueNextPage = true;
            }
        }

        if ($shouldQueueNextPage) {
            $queue = $this->queueFactory->get('esn_activities_api_sync');
            $queue->createItem([
                'apiKey' => $apiKey,
                'page' => $page + 1,
                'countryCode' => $countryCode,
                'intervalTimestamp' => $intervalTimestamp,
                'isFullSync' => $isFullSync,
            ]);
        } else {
            $this->logger->info('Sync finished: The Fast Sync threshold has been reached (ended at page @page).', [
                '@page' => $page,
            ]);
        }
    }
}