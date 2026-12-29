<?php

namespace NebuMath\Standard\BooleanAlgebra\Bitwise;

class BitwiseOperation
{
    public static function and(int $a, int $b): int{
        return $a & $b;
    }
    public static function or(int $a, int $b): int{
        return $a | $b;
    }
    public static function xor(int $a, int $b): int{
        return $a ^ $b;
    }
    public static function not(int $a): int{
        return ~$a;
    }
    public static function shiftLeft(int $a, int $n): int{
        return $a << $n;
    }
    public static function shiftRight(int $a, int $n): int{
        return $a >> $n;
    }
}