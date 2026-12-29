<?php

namespace NebuMath\Standard\Series\Base;

class Sigma
{
    public static function sum(callable $term, int $start, int $end): float{
        $sum = 0;
        for ($n = $start; $n <= $end; $n++) {
            $sum += $term($n);
        }
        return $sum;
    }

}