<?php

namespace NebuMath\Facades;

use NebuMath\Helpers\FunctionManager;
use NebuMath\Standard\Functions\Trigonometry\Cos;
use NebuMath\Standard\Functions\Trigonometry\Cot;
use NebuMath\Standard\Functions\Trigonometry\Sin;
use NebuMath\Standard\Functions\Trigonometry\Tan;

class Trigonometry
{
    public static function sin(float $n, bool $isRad = true): float{
        return FunctionManager::run(Sin::class, $n, $isRad);
    }
    public static function cos(float $n): float{
        return FunctionManager::run(Cos::class, $n);
    }
    public static function tan(float $n): float{
        return FunctionManager::run(Tan::class, $n);
    }
    public static function cot(float $n): float{
        return FunctionManager::run(Cot::class, $n);
    }
}