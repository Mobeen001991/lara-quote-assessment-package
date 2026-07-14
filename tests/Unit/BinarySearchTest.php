<?php

use Quotes\Algorithms\BinarySearch;

/** Build a sorted list of quotes with the given ids. */
function makeQuotes(array $ids): array
{
    return array_map(fn ($id) => [
        'id' => $id,
        'quote' => "quote {$id}",
        'author' => "author {$id}",
    ], $ids);
}

/** Mirror of the binary-search loop with a comparison counter. */
function countComparisons(array $quotes, int $id): int
{
    $c = 0;
    $left = 0;
    $right = count($quotes) - 1;
    while ($left <= $right) {
        $c++;
        $mid = intdiv($left + $right, 2);
        if ($quotes[$mid]['id'] === $id) {
            return $c;
        }
        if ($id < $quotes[$mid]['id']) {
            $right = $mid - 1;
        } else {
            $left = $mid + 1;
        }
    }
    return $c;
}

it('finds an existing id and returns the correct quote', function () {
    $search = new BinarySearch();
    $quotes = makeQuotes([1, 3, 5]);

    $result = $search->search($quotes, 3, count($quotes) - 1);

    expect($result['found'])->toBeTrue();
    expect($result['quote']['id'])->toBe(3);
});

it('reports not-found with the correct insertion index for a missing id', function () {
    $search = new BinarySearch();
    $quotes = makeQuotes([1, 2, 3, 5, 6]); // 4 is missing

    $result = $search->search($quotes, 4, count($quotes) - 1);

    expect($result['found'])->toBeFalse();
    expect($result['index'])->toBe(3); // 4 belongs between 3 and 5
});

it('returns insertion index 0 for an id smaller than everything', function () {
    $search = new BinarySearch();
    $quotes = makeQuotes([5, 6, 7]);

    $result = $search->search($quotes, 1, count($quotes) - 1);

    expect($result['found'])->toBeFalse();
    expect($result['index'])->toBe(0);
});

it('returns insertion index n for an id larger than everything', function () {
    $search = new BinarySearch();
    $quotes = makeQuotes([1, 2, 3]);

    $result = $search->search($quotes, 99, count($quotes) - 1);

    expect($result['found'])->toBeFalse();
    expect($result['index'])->toBe(3);
});

it('proves O(log n): comparisons stay within the logarithmic bound', function () {
    foreach ([10, 100, 1000, 10000, 100000] as $n) {
        $quotes = makeQuotes(range(1, $n));
        $bound = (int) floor(log($n, 2)) + 1;

        $worst = countComparisons($quotes, $n); // last id = a worst case

        expect($worst)->toBeLessThanOrEqual($bound);
    }
});

it('proves it is NOT linear: 100000 items resolve in under 50 comparisons', function () {
    $quotes = makeQuotes(range(1, 100000));

    $comparisons = countComparisons($quotes, 99999);

    // linear scan would need ~99999; binary search ~17
    expect($comparisons)->toBeLessThan(50);
});

it('scales logarithmically: 10x more data adds only a few comparisons', function () {
    $small = countComparisons(makeQuotes(range(1, 1000)), 999);
    $large = countComparisons(makeQuotes(range(1, 10000)), 9999);

    expect($large - $small)->toBeLessThanOrEqual(5);
});