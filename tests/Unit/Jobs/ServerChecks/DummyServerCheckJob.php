<?php

namespace Tests\Unit\Jobs\ServerChecks;

use App\Jobs\ServerChecks\BaseServerCheckJob;

class DummyServerCheckJob extends BaseServerCheckJob
{
    public bool $performed = false;

    protected function perform(array $payload, array $settings): void
    {
        $this->performed = true;
    }

    protected function checkName(): string
    {
        return 'DummyCheck';
    }
}
