<?php

namespace NebuMath\Standard\Exponential\Operations;

use NebuMath\Facades\Operation;
use NebuMath\Standard\Analysis\Comparisons\Comparison;
use NebuMath\Standard\NumberTheory\Divisibility\parity;

class Power
{
    public static function pow(float $a, int $b): float{
        if (Comparison::equals($b, 0)) return 1;
        if (Comparison::lessThan($b, 0)) return Operation::divide(1, self::pow($a, -$b));
        $result = 1;
        while (Comparison::greaterThan($b, 0)) {
            if (parity::isOdd($b)){
                $result = Operation::multiply($result, $a);
            }
            $a = Operation::multiply($a, $a);
            $b = Operation::intDiv($b, 2);
        }
        return $result;
    }
}