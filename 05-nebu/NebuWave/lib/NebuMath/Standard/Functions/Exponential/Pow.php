<?php

namespace NebuMath\Standard\Functions\Exponential;

use NebuMath\Helpers\MathHelper;
use NebuMath\Standard\Contracts\MathFunctionInterface;
use NebuMath\Standard\Exponential\Operations\Power;

class Pow implements MathFunctionInterface
{
    public static function calculate(...$number): float
    {
        return MathHelper::reducePairs([Power::class, 'pow'], ...$number);
    }
}