<?php

namespace NebuMath\Standard\Constants;

class Pi
{
    public const VALUE = 3.14159265358979323846;
    public const TOW_PI = 6.28318530717958647692;
    public const HALF_PI = 1.57079632679489661923;

    public static function get(): float{
        return self::VALUE;
    }
}