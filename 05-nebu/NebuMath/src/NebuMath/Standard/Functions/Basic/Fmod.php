<?php

namespace NebuMath\Standard\Functions\Basic;

use NebuMath\Standard\ArithmeticOperations\Operations\Modulo;
use NebuMath\Standard\Contracts\MathFunctionInterface;

class Fmod implements MathFunctionInterface
{
    public static function calculate(...$number): float
    {
        return Modulo::fmod($number[0], $number[1]);
    }
}