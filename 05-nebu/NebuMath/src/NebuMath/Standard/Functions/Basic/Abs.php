<?php

namespace NebuMath\Standard\Functions\Basic;

use NebuMath\Standard\Analysis\Comparisons\Comparison;
use NebuMath\Standard\Contracts\MathFunctionInterface;

class Abs implements MathFunctionInterface
{
    public static function calculate($number): int|float
    {
        return Comparison::lessThan($number, 0) ? Negate::calculate($number) : $number;
    }
}