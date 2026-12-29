<?php

namespace NebuMath\Standard\ArithmeticOperations\Operations;

use NebuMath\Standard\ArithmeticOperations\Interfaces\OperationInterface;

class Multiplication implements OperationInterface
{
    public static function operate(float|int $a, float|int $b): int|float|null
    {
        return $a * $b;
    }
}