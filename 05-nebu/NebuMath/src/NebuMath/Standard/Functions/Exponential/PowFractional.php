<?php

namespace NebuMath\Standard\Functions\Exponential;

use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Exponential\Operations\Power;

class PowFractional implements MathFunctionInterface
{
    public static function calculate(...$number): float
    {
        return Power::powFractional($number[0], $number[1], $number[2]);
    }
}