<?php

namespace NebuMath\Standard\ArithmeticOperations\Operations;

use NebuMath\Standard\ArithmeticOperations\Interfaces\OperationInterface;
use NebuMath\Standard\NumericOperations\Rounding\Floor;

class Modulo
{
    public static function operate(int $a, int $b): ?int{
        if ($b == 0) return null;
        return $a - Division::intDiv($a, $b) * $b;
    }
    public static function fmod(float $x, float $y): float{
        if ($y == 0.0) return NAN;
        return $x - $y * Floor::floor($x / $y);
    }
}