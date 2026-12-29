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
    public static function powFractional(float $a, float $p, float $q): float{
        if ($q == 1) return Operation::pow($a, $p);
        $ap = 1;
        for ($i = 0; $i < Operation::abs($p); $i++) {
            $ap *= $a;
        }
        if ($p < 0) $ap = 1 / $ap;
        return Operation::root($ap, $q);
    }
}