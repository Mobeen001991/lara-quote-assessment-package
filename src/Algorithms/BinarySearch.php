<?php

namespace Quotes\Algorithms;

class BinarySearch
{
    public function search(array $quotes, int $id, int $right, int $left = 0): array
    {
        if ($left > $right) {
            return [
                'found' => false,
                'index' => $left,
                'quote' => null,
            ];
        }
        $midIndex = intdiv($left + $right, 2);

        if ($id === $quotes[$midIndex]['id']) {
            return [
                'found' => true,
                'index' => $midIndex,
                'quote' => $quotes[$midIndex],
            ];
        }

        if ($id < $quotes[$midIndex]['id']) {
            return $this->search($quotes, $id, $midIndex - 1, $left);
        }

        return $this->search($quotes, $id, $right, $midIndex + 1);
    }
}