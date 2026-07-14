<?php
namespace Quotes\Repositories;

use Illuminate\Support\Facades\Cache;

class QuoteCacheRepository
{
    private const CACHE_KEY = 'quotes';

    public function all(): array
    {
        $quotes = Cache::get(self::CACHE_KEY);
        return $quotes['quotes']['quotes'] ?? [];
    }
    public function total(): int
    {
        $cache = Cache::get(self::CACHE_KEY);
        if (!is_array($cache)) {
            return 0;
        }
        return $cache['quotes']['total'] ?? count($cache['quotes']['quotes'] ?? []);
    }
    public function put(array $quotes, int $total): void
    {
        $ttl = config('quotes.cache_ttl', 60);
        Cache::put(self::CACHE_KEY, [
            'is_hydrated' => true,
            'quotes' => [
                'quotes' => $quotes,
                'total'  => $total,
            ],
        ], $ttl);
    }

}