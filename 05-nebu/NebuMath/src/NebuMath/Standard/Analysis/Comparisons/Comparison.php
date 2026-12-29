<?php

namespace NebuMath\Standard\Analysis\Comparisons;

class Comparison
{
    public static function equals(mixed $a, mixed $b): bool{
        return $a === $b;
    }
    public static function notEquals(mixed $a, mixed $b): bool{
        return $a !== $b;
    }
    public static function greaterThan(int|float $a, int|float $b): bool{
        return $a > $b;
    }
    public static function lessThan(int|float $a, int|float $b): bool{
        return $a < $b;
    }
    public static function greaterThanOrEqual(int|float $a, int|float $b): bool{
        return $a >= $b;
    }
    public static function lessThanOrEqual(int|float $a, int|float $b): bool{
        return $a <= $b;
    }
}