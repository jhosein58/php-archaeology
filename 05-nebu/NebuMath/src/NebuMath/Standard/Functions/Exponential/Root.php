<?php

namespace NebuMath\Standard\Functions\Exponential;

use NebuMath\Standard\Contracts\MathFunctionInterface;

class Root implements MathFunctionInterface
{
    public static function calculate(...$number): int|float
    {
        return \NebuMath\Standard\Exponential\Operations\Root::nth_root($number[0], $number[1]);
    }
}