<?php

use Quotes\Algorithms\Sortedmerge;

function qm(array $ids): array
{
    return array_map(fn ($id) => ['id' => $id, 'quote' => "q{$id}", 'author' => "a{$id}"], $ids);
}

function idsOf(array $quotes): array
{
    return array_column($quotes, 'id');
}

it('merges two disjoint sorted lists', function () {
    $out = (new Sortedmerge())->mergeQuotes(qm([1, 2, 3]), qm([4, 5, 6]));
    expect(idsOf($out))->toBe([1, 2, 3, 4, 5, 6]);
});

it('interleaves out-of-order blocks (page 5 then page 2)', function () {
    $out = (new Sortedmerge())->mergeQuotes(qm([121, 122, 123]), qm([31, 32, 33]));
    expect(idsOf($out))->toBe([31, 32, 33, 121, 122, 123]);
});

it('dedups an overlapping id', function () {
    $out = (new Sortedmerge())->mergeQuotes(qm([1, 2, 45]), qm([44, 45, 46]));
    expect(idsOf($out))->toBe([1, 2, 44, 45, 46]);
});

it('inserts a lone id into sorted position', function () {
    $out = (new Sortedmerge())->mergeQuotes(qm([1, 2, 3, 30]), qm([15]));
    expect(idsOf($out))->toBe([1, 2, 3, 15, 30]);
});

it('handles empty cache and empty page', function () {
    $merge = new Sortedmerge();
    expect(idsOf($merge->mergeQuotes([], qm([1, 2]))))->toBe([1, 2]);
    expect(idsOf($merge->mergeQuotes(qm([1, 2]), [])))->toBe([1, 2]);
});