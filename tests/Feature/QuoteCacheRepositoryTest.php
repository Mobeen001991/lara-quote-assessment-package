<?php

use Illuminate\Support\Facades\Cache;
use Quotes\Repositories\QuoteCacheRepository;

beforeEach(fn () => Cache::flush());

it('sets the is_hydrated flag when it writes', function () {
    $repo = new QuoteCacheRepository();

    $repo->put([['id' => 1, 'quote' => 'a', 'author' => 'x']], 1);

    expect(Cache::get('quotes')['is_hydrated'])->toBeTrue();
});

it('stores and reads back the quotes', function () {
    $repo = new QuoteCacheRepository();
    $quotes = [
        ['id' => 1, 'quote' => 'a', 'author' => 'x'],
        ['id' => 2, 'quote' => 'b', 'author' => 'y'],
    ];

    $repo->put($quotes, 2);

    expect($repo->all())->toBe($quotes)
        ->and($repo->total())->toBe(2);
});

it('gives back an empty list when nothing is cached', function () {
    $repo = new QuoteCacheRepository();

    expect($repo->all())->toBe([]);
});

it('gives total 0 on an empty cache', function () {
    $repo = new QuoteCacheRepository();

    expect($repo->total())->toBe(0);
});

it('keeps the array keys sequential', function () {
    $repo = new QuoteCacheRepository();
    $quotes = [
        ['id' => 1, 'quote' => 'a', 'author' => 'x'],
        ['id' => 2, 'quote' => 'b', 'author' => 'y'],
        ['id' => 3, 'quote' => 'c', 'author' => 'z'],
    ];

    $repo->put($quotes, 3);

    expect(array_keys($repo->all()))->toBe([0, 1, 2])
        ->and(array_column($repo->all(), 'id'))->toBe([1, 2, 3]);
});

it('counts the quotes when no total was stored', function () {
    // quotes present, but no total key
    Cache::put('quotes', [
        'is_hydrated' => true,
        'quotes' => [
            'quotes' => [
                ['id' => 1, 'quote' => 'a', 'author' => 'x'],
                ['id' => 2, 'quote' => 'b', 'author' => 'y'],
            ],
        ],
    ], 3600);

    $repo = new QuoteCacheRepository();

    expect($repo->total())->toBe(2);
});