<?php

namespace NebuMath\Facades;

use NebuMath\Standard\ArithmeticOperations\Operations\{Modulo, Multiplication};
use NebuMath\Helpers\MathHelper;
use NebuMath\Helpers\RoundingHelper;
use NebuMath\Standard\ArithmeticOperations\Interfaces\OperationInterface;
use NebuMath\Standard\ArithmeticOperations\Operations\Addition;
use NebuMath\Standard\ArithmeticOperations\Operations\Division;
use NebuMath\Standard\ArithmeticOperations\Operations\Subtraction;
use NebuMath\Standard\Exponential\Operations\Power;

class Operation
{
    private static function operate($operation, int|float ...$args): int|float
    {
        return MathHelper::reducePairs([$operation, 'operate'], ...$args);
    }

    public static function add(...$args): int|float
    {
        return self::operate(Addition::class, ...$args);
    }

    public static function subtract(...$args): int|float
    {
        return self::operate(Subtraction::class, ...$args);
    }

    public static function multiply(...$args): int|float
    {
        return self::operate(Multiplication::class, ...$args);
    }

    public static function divide(...$args): int|float|null
    {
        return self::operate(Division::class, ...$args);
    }

    public static function intDiv(...$args): int
    {
        return RoundingHelper::toInt(self::divide(...$args));
    }
    public static function mod(int $a, int $b): int{
        return Modulo::operate($a, $b);
    }
    public static function pow(float $a, int $b): float
    {
        return Power::pow($a, $b);
    }

}