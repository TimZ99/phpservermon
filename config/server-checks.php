<?php

use App\Jobs\ServerChecks\ContentRegex;
use App\Jobs\ServerChecks\Headers;
use App\Jobs\ServerChecks\Latency;
use App\Jobs\ServerChecks\SSLActive;
use App\Jobs\ServerChecks\SSLCertificateValid;
use App\Jobs\ServerChecks\SSLExpiration;
use App\Jobs\ServerChecks\StatusCode;

return [
    'StatusCode' => [
        'job' => StatusCode::class,
        'description' => 'Ensures HTTP status codes stay within the 200–399 range.',
    ],
    'SSL_active' => [
        'job' => SSLActive::class,
        'description' => 'Verifies that HTTPS is active for the monitored endpoint.',
    ],
    'SSL_certificate_valid' => [
        'job' => SSLCertificateValid::class,
        'description' => 'Checks whether the SSL certificate is currently valid.',
    ],
    'SSL_expiration' => [
        'job' => SSLExpiration::class,
        'description' => 'Warns when the certificate is close to expiring.',
    ],
    'ContentRegex' => [
        'job' => ContentRegex::class,
        'description' => 'Matches the response body against a regex pattern.',
    ],
    'Latency' => [
        'job' => Latency::class,
        'description' => 'Measures request latency and flags thresholds.',
    ],
    'Headers' => [
        'job' => Headers::class,
        'description' => 'Validates required response headers.',
    ],
];
