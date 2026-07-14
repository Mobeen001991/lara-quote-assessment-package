<?php
namespace Quotes\Services;

use Illuminate\Support\Facades\Cache;
use Quotes\Exceptions\RateLimitExceededException;

class RateLimiter
{
    private int $maxLimit;
    private int $window;

    public function __construct()
    {
        $this->maxLimit    = config('quotes.rate_limit.max_calls');
        $this->window = config('quotes.rate_limit.api_window');
    }

    public function execute(string $key = 'quotes:api'): void
    {
        $countKey = "ratelimit:{$key}:count";
        $resetKey = "ratelimit:{$key}:reset";

        $count = Cache::get($countKey, 0);

        if ($count >= $this->maxLimit) {
            $resetAt   = Cache::get($resetKey, time() + $this->window);
            $retryAfter = max(1, $resetAt - time());
            throw new RateLimitExceededException($retryAfter);
        }

        if ($count === 0) {
            Cache::put($resetKey, time() + $this->window, $this->window);
        }
        Cache::put($countKey, $count + 1, $this->window);
    }
}