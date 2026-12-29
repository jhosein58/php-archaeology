<?php

namespace NebuMath\Standard\ArithmeticOperations\Operations;

use NebuMath\Helpers\RoundingHelper;
use NebuMath\Standard\ArithmeticOperations\Interfaces\OperationInterface;

class Division implements OperationInterface
{
    public static function operate(float|int $a, float|int $b): int|float|null
    {
        return $b === 0 ? null : ($a / $b);
    }
    public static function intDiv(float|int $a, float|int $b): int{
        return RoundingHelper::toInt(self::operate($a, $b));
    }
}