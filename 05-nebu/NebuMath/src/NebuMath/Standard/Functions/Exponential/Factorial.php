<?php

namespace NebuMath\Standard\Functions\Exponential;

use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Computational\Factorial as FactorialComputation;
class Factorial implements MathFunctionInterface
{
    public static function calculate($number): int|float
    {
        return FactorialComputation::compute($number);
    }
}