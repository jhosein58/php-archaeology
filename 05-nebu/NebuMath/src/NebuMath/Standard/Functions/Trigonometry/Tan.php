<?php

namespace NebuMath\Standard\Functions\Trigonometry;

use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Trigonometry\Tan as TrigonometryTan;
class Tan implements MathFunctionInterface
{
    public static function calculate($number): float
    {
        return TrigonometryTan::calculate($number);
    }
}