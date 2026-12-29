<?php

namespace NebuMath\Standard\Trigonometry;

use NebuMath\Facades\Operation;

class Tan
{
    public static function calculate(float $x, int $terms = 10, bool $isRad = false): float{
        return Operation::divide(
            Sin::calculate($x, $terms, $isRad),
            Cos::calculate($x, $terms, $isRad),
        );
    }
}