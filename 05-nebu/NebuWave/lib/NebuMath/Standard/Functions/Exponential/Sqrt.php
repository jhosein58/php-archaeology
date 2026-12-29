<?php

namespace NebuMath\Standard\Functions\Exponential;

use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Exponential\Operations\SquareRoot;

class Sqrt implements MathFunctionInterface
{
    public static function calculate($number): int|float{
        return SquareRoot::newtonSqrt($number);
    }
}