<?php

namespace NebuMath\Standard\NumericOperations\Rounding;

use NebuMath\Helpers\RoundingHelper;

class Floor
{
    public static function floor(float $value): int{
        return RoundingHelper::truncate($value, false);
    }
}