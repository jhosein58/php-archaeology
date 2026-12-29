<?php

namespace NebuMath\Helpers;

class RoundingHelper
{
    public static function truncate(float $value, bool $up): int
    {
        $intValue = (int)$value;
        return (($up ? $value > 0 : $value < 0) && $value != $intValue) ?
            $intValue + ($up ? +1 : -1) : $intValue;
    }
    public static function toInt(float $value): int{
        return (int)$value;
    }
}