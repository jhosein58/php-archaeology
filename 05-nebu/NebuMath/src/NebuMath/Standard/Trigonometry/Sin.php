<?php

namespace NebuMath\Standard\Trigonometry;

use NebuMath\Facades\Operation;
use NebuMath\Standard\Conversion\Angle\AngleNormalizer;
use NebuMath\Standard\Conversion\Angle\Degree;
use NebuMath\Standard\Series\Taylor;

class Sin
{
    public static function calculate(float $x,  bool $isRad = false): float
    {
        if (!$isRad) {
            $x = Degree::toRadian($x);
        }
        $x = AngleNormalizer::normalizeRadians($x);

        $x2 = Operation::pow($x, 2);
        return $x * (1 - ($x2 / 6) + (Operation::pow($x2, 2) / 120) - (Operation::pow($x2, 3) / 5040));
    }
}