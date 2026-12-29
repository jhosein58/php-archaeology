<?php

namespace NebuMath\Facades;

use NebuMath\Helpers\FunctionManager;
use NebuMath\Helpers\MathHelper;
use NebuMath\Helpers\RoundingHelper;
use NebuMath\Standard\ArithmeticOperations\Operations\{Modulo, Multiplication};
use NebuMath\Standard\ArithmeticOperations\Operations\Addition;
use NebuMath\Standard\ArithmeticOperations\Operations\Division;
use NebuMath\Standard\ArithmeticOperations\Operations\Subtraction;
use NebuMath\Standard\Functions\Basic\Abs;
use NebuMath\Standard\Functions\Basic\Fmod;
use NebuMath\Standard\Functions\Basic\Negate;
use NebuMath\Standard\Functions\Exponential\Factorial;
use NebuMath\Standard\Functions\Exponential\Pow;
use NebuMath\Standard\Functions\Exponential\PowFractional;
use NebuMath\Standard\Functions\Exponential\Root;
use NebuMath\Standard\Functions\Exponential\Sqrt;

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
    public static function fmod(float $a, float $b): float
    {
        return FunctionManager::run(Fmod::class, $a, $b);
    }
    public static function pow(float $a, int ...$b): float
    {
        return FunctionManager::run(Pow::class, $a, ...$b);
    }
    public static function powFractional(float $a, float $b, float $c): float
    {
        return FunctionManager::run(PowFractional::class, $a, $b, $c);
    }
    public static function sqrt(int|float $n): int|float{
        return FunctionManager::run(Sqrt::class, $n);
    }
    public static function root(int|float $a, int|float $b): int|float{
        return FunctionManager::run(Root::class, $a, $b);
    }
    public static function negate(int|float $n): int|float{
        return FunctionManager::run(Negate::class, $n);
    }
    public static function abs(int|float $n): int|float{
        return FunctionManager::run(Abs::class, $n);
    }
    public static function factorial(int|float $n): int|float{
        return FunctionManager::run(Factorial::class, $n);
    }

}