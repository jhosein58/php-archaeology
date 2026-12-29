<?php

namespace NebuMath\Standard\Functions\Trigonometry;

use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Trigonometry\Cot as CotTrigonometry;
class Cot implements MathFunctionInterface
{
    public static function calculate($number): float
    {
        return CotTrigonometry::calculate($number);
    }
}