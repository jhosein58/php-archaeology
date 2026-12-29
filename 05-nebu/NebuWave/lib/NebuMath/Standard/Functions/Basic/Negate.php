<?php

namespace NebuMath\Standard\Functions\Basic;

use NebuMath\Facades\Operation;
use NebuMath\Standard\Contracts\MathFunctionInterface;

class Negate implements MathFunctionInterface
{
    public static function calculate($number): int|float
    {
        return Operation::multiply($number, -1);
    }
}