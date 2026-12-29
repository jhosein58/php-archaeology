<?php

namespace NebuMath\Standard\Conversion\Angle;

use NebuMath\Facades\Constants;
use NebuMath\Facades\Operation;

class Degree
{
    public static function toRadian(float $degree): float{
        return Operation::multiply($degree, Operation::divide(Constants::PI, 180));
    }
    public static function toGrad(float $degree): float{
        return Operation::multiply($degree, Operation::divide(10, 9));
    }
}