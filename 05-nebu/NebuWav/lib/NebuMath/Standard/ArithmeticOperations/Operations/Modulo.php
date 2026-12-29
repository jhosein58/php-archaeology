<?php

namespace NebuMath\Standard\ArithmeticOperations\Operations;

use NebuMath\Standard\ArithmeticOperations\Interfaces\OperationInterface;

class Modulo
{
    public static function operate(int $a, int $b): ?int{
        if ($b == 0) return null;
        return $a - Division::intDiv($a, $b) * $b;
    }
}