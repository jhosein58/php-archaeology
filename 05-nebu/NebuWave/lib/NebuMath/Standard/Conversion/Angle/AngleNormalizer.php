<?php

namespace NebuMath\Standard\Conversion\Angle;

use NebuMath\Facades\Constants;
use NebuMath\Facades\Operation;
class AngleNormalizer
{
    public static function normalizeDegree(float $x): float{
        return  Operation::fmod($x + 180, 360) - 180;
    }
    public static function normalizeRadians(float $x): float{
        return Operation::fmod($x + Constants::PI, 2 * Constants::PI) - Constants::PI;
    }
    public static function normalize(float $x, bool $isRad = false): float{
        return $isRad ? self::normalizeRadians($x) : self::normalizeDegree($x);
    }
}