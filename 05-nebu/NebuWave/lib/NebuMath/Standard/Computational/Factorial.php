<?php

namespace NebuMath\Standard\Computational;

class Factorial
{
    public static function compute(int $n): int|float{
        if ($n < 0) return NAN;
        $result = 1;
        for($i = 2; $i <= $n; $i++){
            $result *= $i;
        }
        return $result;
    }
    public static function factorialApprox(int $n): int{
    }
}