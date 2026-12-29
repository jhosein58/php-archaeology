<?php

namespace NebuMath\Standard\NumberTheory\Divisibility;

use NebuMath\Standard\BooleanAlgebra\Bitwise\BitwiseOperation;

class parity
{
    public static function isEven(int $n): bool{
        return BitwiseOperation::and($n, 1) === 0;
    }
    public static function isOdd(int $n): bool{
        return !self::isEven($n);
    }
}