<?php

namespace NebuMath\Standard\Exponential\Operations;
use NebuMath\Facades\Operation;


class Root
{
     public static function nth_root($x, $n, $tolerance = 1e-10): int|float {
        $guess = $x / $n;
        while (Operation::abs(Operation::pow($guess, $n) - $x) > $tolerance) {
            $guess = (( $n - 1 ) * $guess + $x / Operation::pow($guess, $n - 1)) / $n;
        }
        return $guess;
    }
}