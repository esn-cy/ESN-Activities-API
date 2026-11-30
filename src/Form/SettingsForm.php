<?php /** @noinspection PhpUnused */

namespace Drupal\esn_activities_api\Form;

use Drupal;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\TypedConfigManagerInterface;
use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Queue\QueueInterface;
use Drupal\Core\Queue\QueueWorkerInterface;
use Drupal\Core\Render\Markup;
use Drupal\Core\State\StateInterface;
use Drupal\Core\Url;
use Drupal\esn_activities_api\Config\ActivitiesSettings;
use Drupal\esn_activities_api\Service\CronService;
use Exception;
use Symfony\Component\DependencyInjection\ContainerInterface;

class SettingsForm extends ConfigFormBase
{
    protected CronService $cronService;
    protected StateInterface $state;

    public function __construct(
        ConfigFactoryInterface      $configFactory,
        TypedConfigManagerInterface $typedConfigManager,
        CronService                 $cronService,
        StateInterface              $state,
    )
    {
        parent::__construct($configFactory, $typedConfigManager);
        $this->cronService = $cronService;
        $this->state = $state;
    }

    public static function create(ContainerInterface $container): self
    {
        /** @var ConfigFactoryInterface $configFactory */
        $configFactory = $container->get('config.factory');

        /** @var TypedConfigManagerInterface $typedConfigManager */
        $typedConfigManager = $container->get('config.typed');

        /** @var CronService $cronService */
        $cronService = $container->get('esn_activities_api.cron_service');

        /** @var StateInterface $state */
        $state = $container->get('state');

        return new static(
            $configFactory,
            $typedConfigManager,
            $cronService,
            $state,
        );
    }


    /**
     * {@inheritdoc}
     */
    public function getFormId(): string
    {
        return 'esn_activities_api_settings_form';
    }

    /**
     * {@inheritdoc}
     */
    public function buildForm(array $form, FormStateInterface $form_state): array
    {
        $activitiesSettings = new ActivitiesSettings($this->configFactory());

        $form['sync'] = [
            '#type' => 'details',
            '#title' => $this->t('Country Settings'),
            '#description' => $this->t('Configuration for the parameters needed for syncing the activities.'),
            '#open' => true
        ];

        $form['sync']['enabled'] = [
            '#type' => 'checkbox',
            '#title' => $this->t("Enable Activities Sync"),
            '#description' => $this->t('This will enable the syncing of activities with every cron run.'),
            '#default_value' => $activitiesSettings->getSyncEnabled(),
        ];

        $form['sync']['api_key'] = [
            '#type' => 'textfield',
            '#title' => $this->t('ESN API Key'),
            '#description' => $this->t('Enter the API key obtained from Erasmus Generation API.'),
            '#default_value' => $activitiesSettings->getAPIKey(),
            '#required' => true
        ];

        $form['intervals'] = [
            '#type' => 'details',
            '#title' => $this->t('Intervals Settings'),
            '#description' => $this->t('Configuration for the parameters needed for the sync intervals.'),
            '#open' => true
        ];

        $intervalOptions = [
            'D' => $this->t('Day(s)'),
            'M' => $this->t('Month(s)'),
            'Y' => $this->t('Year(s)'),
        ];

        $form['intervals']['full_sync'] = [
            '#type' => 'fieldset',
            '#title' => $this->t('Full Sync Interval'),
            '#description' => $this->t('Define how frequently the system should perform a complete historical sync.'),
        ];

        $form['intervals']['full_sync']['container'] = [
            '#type' => 'container',
            '#attributes' => ['class' => ['container-inline']],
        ];

        $form['intervals']['full_sync']['container']['full_sync_number'] = [
            '#type' => 'number',
            '#required' => true,
            '#default_value' => substr($activitiesSettings->getFullSyncInterval(), 1, -1),
        ];

        $form['intervals']['full_sync']['container']['full_sync_period'] = [
            '#type' => 'select',
            '#options' => $intervalOptions,
            '#empty_option' => $this->t('- Select -'),
            '#required' => true,
            '#default_value' => substr($activitiesSettings->getFullSyncInterval(), -1, 1),
        ];

        $form['intervals']['start_time'] = [
            '#type' => 'fieldset',
            '#title' => $this->t('Fast Sync Limit'),
            '#description' => $this->t('Define the cutoff period for the fast sync. Only activities starting within this timeframe (and future ones) will be synced.'),
        ];

        $form['intervals']['start_time']['container'] = [
            '#type' => 'container',
            '#attributes' => ['class' => ['container-inline']],
        ];

        $form['intervals']['start_time']['container']['start_time_number'] = [
            '#type' => 'number',
            '#required' => true,
            '#default_value' => substr($activitiesSettings->getStartTimeInterval(), 1, -1),
        ];

        $form['intervals']['start_time']['container']['start_time_period'] = [
            '#type' => 'select',
            '#options' => $intervalOptions,
            '#empty_option' => $this->t('- Select -'),
            '#required' => true,
            '#default_value' => substr($activitiesSettings->getStartTimeInterval(), -1, 1),
        ];

        $form['country'] = [
            '#type' => 'details',
            '#title' => $this->t('Country Settings'),
            '#description' => $this->t('Configuration for the parameters needed for fetching activities that belong to a specific country.'),
            '#open' => true
        ];

        $form['country']['redirect'] = [
            '#type' => 'markup',
            '#markup' => Markup::create('<p>To select your National Organization please visit the <a style="font-weight: bold" href="' . Url::fromRoute('omnia.settings', [], ['absolute' => true])->toString() . '">Omnia Settings</a>.</p>')
        ];

        $form['country']['global_mode'] = [
            '#type' => 'checkbox',
            '#title' => $this->t("Enable Global Mode"),
            '#description' => $this->t('This will remove the National Organization limit, so all activities will be synced.'),
            '#default_value' => $activitiesSettings->getGlobalMode(),
        ];

        $form['manual_sync'] = [
            '#type' => 'details',
            '#title' => $this->t('Manual Sync'),
            '#description' => $this->t('Allows you to perform a manual sync now.'),
            '#open' => true
        ];

        $form['manual_sync']['fast_sync'] = [
            '#type' => 'submit',
            '#value' => $this->t('Manual Fast Sync'),
            '#submit' => ['::manualFastSync'],
        ];

        $form['manual_sync']['full_sync'] = [
            '#type' => 'submit',
            '#value' => $this->t('Manual Full Sync'),
            '#submit' => ['::manualFullSync'],
        ];

        return parent::buildForm($form, $form_state);
    }

    /**
     * {@inheritdoc}
     */
    public function submitForm(array &$form, FormStateInterface $form_state): void
    {
        $activitiesSettings = new ActivitiesSettings($this->configFactory(), true);

        $activitiesSettings
            ->setSyncEnabled($form_state->getValue('enabled'))
            ->setAPIKey($form_state->getValue('api_key'))
            ->setFullSyncInterval('P' . $form_state->getValue('full_sync_number') . $form_state->getValue('full_sync_period'))
            ->setStartTimeInterval('P' . $form_state->getValue('start_time_number') . $form_state->getValue('start_time_period'))
            ->setGlobalMode($form_state->getValue('global_mode'));

        $activitiesSettings->save();

        parent::submitForm($form, $form_state);
    }

    /**
     * {@inheritdoc}
     */
    protected function getEditableConfigNames(): array
    {
        return [ActivitiesSettings::getConfigName()];
    }

    /** @noinspection PhpUnusedParameterInspection */
    public function manualFastSync(array &$form, FormStateInterface $form_state): void
    {
        try {
            $this->cronService->execute(true);
            $this->startBatch();
        } catch (Exception $e) {
            $this->messenger()->addError('Manual Sync Failed: ' . $e->getMessage());
        }
    }

    /** @noinspection PhpUnusedParameterInspection */
    public function manualFullSync(array &$form, FormStateInterface $form_state): void
    {
        $this->state->set('esn_activities_api.last_full_sync', 0);

        try {
            $this->cronService->execute(true);
            $this->startBatch();
        } catch (Exception $e) {
            $this->messenger()->addError('Manual Sync Failed: ' . $e->getMessage());
        }
    }

    protected function startBatch(): void
    {
        $batch = [
            'title' => $this->t('Synchronizing Activities'),
            'operations' => [
                ['\Drupal\esn_activities_api\Form\SettingsForm::processQueueBatch', []],
            ],
            'finished' => '\Drupal\esn_activities_api\Form\SettingsForm::batchFinished',
        ];
        batch_set($batch);
    }

    public static function processQueueBatch(&$context): void
    {
        /** @var QueueInterface $queue */
        $queue = Drupal::service('queue')->get('esn_activities_api_sync');
        /** @var QueueWorkerInterface $queueWorker */
        $queueWorker = Drupal::service('plugin.manager.queue_worker')->createInstance('esn_activities_api_sync');
        $context['finished'] = 0.25;
        if ($item = $queue->claimItem()) {
            try {
                $queueWorker->processItem($item->data);
                $queue->deleteItem($item);
                $context['finished'] = 0.25 + (1 - pow(0.8, ($item->data['page'] ?? 0) + 1));
                $context['message'] = 'Importing activities... Please wait.';
            } catch (Exception $e) {
                $queue->releaseItem($item);
                $context['results']['errors'][] = $e->getMessage();
                $context['finished'] = 1;
            }
        } else {
            $context['finished'] = 1;
        }
    }

    /** @noinspection PhpUnusedParameterInspection */
    public static function batchFinished($success, $results, $operations): void
    {
        if ($success && empty($results['errors'])) {
            Drupal::messenger()->addStatus('All activities were synchronized successfully!');
        } else {
            Drupal::messenger()->addError('The synchronization encountered an error.');
            if (!empty($results['errors'])) {
                foreach ($results['errors'] as $error) {
                    Drupal::messenger()->addError($error);
                }
            }
        }
    }
}