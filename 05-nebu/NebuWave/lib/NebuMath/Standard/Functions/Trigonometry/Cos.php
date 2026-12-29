<?php

namespace NebuMath\Standard\Functions\Trigonometry;

use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Trigonometry\Cos as CosTrigonometry;
class Cos implements MathFunctionInterface
{
    public static function calculate($number): float
    {
        return CosTrigonometry::calculate($number);
    }
}