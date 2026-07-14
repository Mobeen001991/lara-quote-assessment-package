<?php

use Illuminate\Support\Facades\Cache;
use Quotes\Services\RateLimiter;
use Quotes\Exceptions\RateLimitExceededException;

beforeEach(fn () => Cache::flush());

it('allows requests under the limit', function () {
    config(['quotes.rate_limit.max_calls' => 3, 'quotes.rate_limit.api_window' => 60]);
    $limiter = new RateLimiter();

    $limiter->execute();
    $limiter->execute();
    $limiter->execute();

    expect(true)->toBeTrue(); // reached here without throwing
});

it('throws immediately when the limit is exceeded (non-blocking)', function () {
    config(['quotes.rate_limit.max_calls' => 2, 'quotes.rate_limit.api_window' => 60]);
    $limiter = new RateLimiter();

    $limiter->execute();
    $limiter->execute();

    $start = microtime(true);
    expect(fn () => $limiter->execute())->toThrow(RateLimitExceededException::class);
    $elapsed = microtime(true) - $start;

    // proves non-blocking: returned instantly, did not sleep the window
    expect($elapsed)->toBeLessThan(1.0);
});

it('persists limit state across separate limiter instances (cache-backed)', function () {
    config(['quotes.rate_limit.max_calls' => 2, 'quotes.rate_limit.api_window' => 60]);

    (new RateLimiter())->execute();
    (new RateLimiter())->execute();

    expect(fn () => (new RateLimiter())->execute())
        ->toThrow(RateLimitExceededException::class);
});

it('carries retryAfter so callers know how long to wait', function () {
    config(['quotes.rate_limit.max_calls' => 1, 'quotes.rate_limit.api_window' => 30]);
    $limiter = new RateLimiter();
    $limiter->execute();

    try {
        $limiter->execute();
        $this->fail('Expected RateLimitExceededException');
    } catch (RateLimitExceededException $e) {
        expect($e->retryAfter)->toBeGreaterThan(0)
            ->and($e->retryAfter)->toBeLessThanOrEqual(30);
    }
});