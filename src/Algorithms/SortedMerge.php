<?php

namespace Quotes\Algorithms;

class Sortedmerge
{
    public function mergeQuotes(array $cachedQuoted, array $newQuotes): array
    {
        $out = [];
        $i = $j = 0;
        $n = count($cachedQuoted);
        $m = count($newQuotes);

        while ($i < $n && $j < $m) {
            if ($cachedQuoted[$i]['id'] < $newQuotes[$j]['id']) {
                $out[] = $cachedQuoted[$i++];
            } elseif ($cachedQuoted[$i]['id'] > $newQuotes[$j]['id']) {
                $out[] = $newQuotes[$j++];
            } else {                   
                $out[] = $newQuotes[$j++];
                $i++;
            }
        }

        while ($i < $n) {
            $out[] = $cachedQuoted[$i++];
        }
        while ($j < $m) {
            $out[] = $newQuotes[$j++];
        }
        return $out;
    }
}