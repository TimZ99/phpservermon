<?php

namespace Tests\Unit\Jobs\ServerChecks;

use App\Jobs\ServerChecks\SSLCertificateValid;

class TestableCertificateValid extends SSLCertificateValid
{
    protected function extractCertificate(array $payload): ?array
    {
        return $payload['certificate'] ?? parent::extractCertificate($payload);
    }
}
