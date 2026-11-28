<?php

namespace Tests\Unit\Jobs\ServerChecks;

use App\Jobs\ServerChecks\SSLExpiration;

class TestableSSLExpiration extends SSLExpiration
{
    protected function extractCertificate(array $payload): ?array
    {
        return $payload['certificate'] ?? parent::extractCertificate($payload);
    }
}
