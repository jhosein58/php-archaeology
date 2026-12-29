<?php

namespace NebuMath\Standard\NumericOperations\Rounding;

use NebuMath\Facades\Operation;
use NebuMath\Helpers\MathHelper;
use NebuMath\Helpers\RoundingHelper;
use NebuMath\Standard\Analysis\Comparisons\Comparison;

class Round
{
    public static function round(float $number, int $precision = 0): float{
        $factor = Operation::pow(10, $precision);
        $shifted = Operation::multiply($number, $factor);

        if (Comparison::greaterThanOrEqual($shifted, 0)){
            $rounded = RoundingHelper::toInt(Operation::add($shifted, 0.5));
        }else{
            $rounded = RoundingHelper::toInt(Operation::subtract($shifted, 0.5));
        }
        return Operation::divide($rounded, $factor);
    }
}