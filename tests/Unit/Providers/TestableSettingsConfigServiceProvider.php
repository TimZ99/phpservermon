<?php

namespace Tests\Unit\Providers;

use App\Providers\SettingsConfigServiceProvider;

class TestableSettingsConfigServiceProvider extends SettingsConfigServiceProvider
{
    public bool $canConnect = true;

    protected function canConnectToDatabase(): bool
    {
        return $this->canConnect;
    }
}
