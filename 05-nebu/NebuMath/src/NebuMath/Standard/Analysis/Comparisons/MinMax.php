<?php

namespace NebuMath\Standard\Analysis\Comparisons;

class MinMax
{
    private static function getExtreme(int|float $a, int|float $b, callable $condition): int|float
    {
        return $condition($a, $b) ? $a : $b;
    }

    public static function min(int|float $a, int|float $b): int|float
    {
        return self::getExtreme($a, $b, fn($a, $b) => $a < $b);
    }

    public static function max(int|float $a, int|float $b): int|float
    {
        return self::getExtreme($a, $b, fn($a, $b) => $a > $b);
    }
    public static function normalizeBounds(int|float $min, int|float $max): array
    {
        return [self::min($min, $max), self::max($min, $max)];
    }
}