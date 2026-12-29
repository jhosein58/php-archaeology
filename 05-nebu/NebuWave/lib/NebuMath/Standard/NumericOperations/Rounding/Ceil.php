<?php

namespace NebuMath\Standard\NumericOperations\Rounding;

use NebuMath\Helpers\RoundingHelper;

class Ceil
{
    public static function ceil(float $value): int{
        return RoundingHelper::truncate($value, true);
    }
}