<?php

declare(strict_types=1);

require_once __DIR__ . '/../tests/bootstrap.php'; // For this standalone monorepo example only.

use GalacticShrine\Ender\RateLimiter\RateLimiter;
use GalacticShrine\Ender\RateLimiter\Storage\InMemoryAttemptStorage;

$Limiter = new RateLimiter(new InMemoryAttemptStorage());
foreach (range(1, 4) as $Number) {
    $Decision = $Limiter->Attempt('example:trusted-client', 3, 60);
    echo sprintf("Request %d: %s (remaining=%d, retry=%d)\n", $Number,
        $Decision->Allowed ? 'allowed' : 'rejected', $Decision->Remaining, $Decision->RetryAfter);
}
// For real multi-process applications, inject SqliteAttemptStorage or a shared backend.
