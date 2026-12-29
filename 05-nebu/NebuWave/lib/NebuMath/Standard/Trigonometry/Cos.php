<?php

namespace NebuMath\Standard\Trigonometry;

use NebuMath\Facades\Operation;
use NebuMath\Standard\Conversion\Angle\Degree;
use NebuMath\Standard\Series\Base\Sigma;

class Cos
{
    public static function calculate(float $x, int $terms = 10, bool $isRad = false): float
    {
        if (!$isRad) {
            $x = Degree::toRadian($x);
        }

        return Sigma::sum(function ($n) use ($x) {
            return Operation::divide(Operation::multiply(Operation::pow(-1, $n),
                Operation::pow($x, $n * 2)), Operation::factorial(2 * $n));
        }, 0, $terms);
    }
}