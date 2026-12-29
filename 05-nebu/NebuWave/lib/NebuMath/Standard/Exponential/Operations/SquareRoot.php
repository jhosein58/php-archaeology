<?php

namespace NebuMath\Standard\Exponential\Operations;

use NebuMath\Facades\Operation;
use NebuMath\Standard\Analysis\Comparisons\Comparison;
use NebuMath\Standard\Functions\Basic\Abs;
use NebuMath\Standard\NumericOperations\Rounding\Round;

class SquareRoot
{
    public static function newtonSqrt($x, $precision = 0.00001): int|float
    {
        if (Comparison::lessThan($x, 0)) return NAN;
        $guess = Operation::divide($x, 2);
        while (Comparison::greaterThan(Abs::calculate(
            Operation::subtract(Operation::pow($guess, 2), $x)),
            $precision)) {
            $guess = Operation::divide(Operation::add($guess, Operation::divide($x, $guess)), 2);
        }
        return Round::round($guess, 6);
    }
}