<?php

namespace Drupal\esn_activities_api\Config;

use Drupal\omnia\Config\SettingsBase;

class ActivitiesSettings extends SettingsBase
{
    public static function getConfigName(): string
    {
        return 'esn_activities_api.settings';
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
}
