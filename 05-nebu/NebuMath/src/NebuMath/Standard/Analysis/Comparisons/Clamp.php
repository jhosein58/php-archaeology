<?php

namespace NebuMath\Standard\Analysis\Comparisons;

class Clamp
{
    public static function clamp(int|float $value, int|float $min, int|float $max): int|float{
        [$min, $max] = MinMax::normalizeBounds($min, $max);
        return MinMax::max($min, MinMax::min($value, $max));
    }
}