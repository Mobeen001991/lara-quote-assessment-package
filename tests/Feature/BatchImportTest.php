<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

beforeEach(fn () => Cache::flush());

it('imports the requested number of quotes', function () {
    Http::fakeSequence()
        ->push([
            'quotes' => [
                ['id' => 1, 'quote' => 'a', 'author' => 'x'],
                ['id' => 2, 'quote' => 'b', 'author' => 'y'],
            ],
            'total' => 4, 'skip' => 0,
        ], 200)
        ->push([
            'quotes' => [
                ['id' => 3, 'quote' => 'c', 'author' => 'z'],
                ['id' => 4, 'quote' => 'd', 'author' => 'w'],
            ],
            'total' => 4, 'skip' => 2,
        ], 200);

    $this->artisan('quotes:batch-import', ['count' => 4])
        ->assertExitCode(0);

    expect(count(Cache::get('quotes')['quotes']['quotes']))->toBe(4);
});

it('waits and retries after a rate limit, then finishes', function () {
    config(['quotes.rate_limit.max_calls' => 100, 'quotes.rate_limit.api_window' => 1]);

    
    Http::fakeSequence()
        ->push(['message' => 'Too Many Requests'], 429)
        ->push([
            'quotes' => [
                ['id' => 1, 'quote' => 'a', 'author' => 'x'],
                ['id' => 2, 'quote' => 'b', 'author' => 'y'],
            ],
            'total' => 2, 'skip' => 0,
        ], 200);

    $this->artisan('quotes:batch-import', ['count' => 2])
        ->assertExitCode(0);

    expect(count(Cache::get('quotes')['quotes']['quotes']))->toBe(2);
});

it('stops when there are no more quotes to fetch', function () {
    Http::fakeSequence()
        ->push([
            'quotes' => [
                ['id' => 1, 'quote' => 'a', 'author' => 'x'],
                ['id' => 2, 'quote' => 'b', 'author' => 'y'],
            ],
            'total' => 2, 'skip' => 0,
        ], 200)
        ->push(['quotes' => [], 'total' => 2, 'skip' => 30], 200);

    // asked for 10 but only 2 exist
    $this->artisan('quotes:batch-import', ['count' => 10])
        ->assertExitCode(0);

    expect(count(Cache::get('quotes')['quotes']['quotes']))->toBe(2);
});

it('fails on a count of zero', function () {
    $this->artisan('quotes:batch-import', ['count' => 0])
        ->assertExitCode(1);
});