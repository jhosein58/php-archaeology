<?php

namespace NebuMath\Standard\Trigonometry;

use NebuMath\Facades\Operation;

class Cot
{
    public static function calculate(float $x, int $terms = 10, bool $isRad = false): float{
        return Operation::divide(
            Cos::calculate($x, $terms, $isRad),
            Sin::calculate($x, $terms, $isRad),
        );
    }
}