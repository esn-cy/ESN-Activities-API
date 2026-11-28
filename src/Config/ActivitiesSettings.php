<?php

namespace Drupal\esn_activities_api\Config;

use Drupal\Core\Config\Config;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Config\ImmutableConfig;

class ActivitiesSettings
{
    public const string CONFIG_NAME = 'esn_activities_api.settings';

    private Config|ImmutableConfig $config;

    public function __construct(ConfigFactoryInterface $config_factory, bool $editable = false)
    {
        if ($editable) {
            $this->config = $config_factory->getEditable(self::CONFIG_NAME);
        } else {
            $this->config = $config_factory->get(self::CONFIG_NAME);
        }
    }

    public function getSyncEnabled(): bool
    {
        return $this->config->get('sync_enabled') ?? false;
    }

    public function setSyncEnabled(bool $value): self
    {
        $this->config->set('sync_enabled', $value);
        return $this;
    }

    public function getAPIKey(): string
    {
        return $this->config->get('api_key') ?? '';
    }

    public function setAPIKey(string $value): self
    {
        $this->config->set('api_key', $value);
        return $this;
    }

    public function getFullSyncInterval(): string
    {
        return $this->config->get('full_sync_interval') ?? '';
    }

    public function setFullSyncInterval(string $value): self
    {
        $this->config->set('full_sync_interval', $value);
        return $this;
    }

    public function getStartTimeInterval(): string
    {
        return $this->config->get('start_time_interval') ?? '';
    }

    public function setStartTimeInterval(string $value): self
    {
        $this->config->set('start_time_interval', $value);
        return $this;
    }

    public function getGlobalMode(): bool
    {
        return $this->config->get('global_mode') ?? false;
    }

    public function setGlobalMode(bool $value): self
    {
        $this->config->set('global_mode', $value);
        return $this;
    }

    public function save(): void
    {
        $this->config->save();
    }
}
