<?php

namespace NebuMath\Standard\Functions\Trigonometry;

use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Trigonometry\Sin as SinTrigonometry;
class Sin implements MathFunctionInterface
{
    public static function calculate(...$number): float
    {
        return SinTrigonometry::calculate($number[0], $number[1]);
    }
}