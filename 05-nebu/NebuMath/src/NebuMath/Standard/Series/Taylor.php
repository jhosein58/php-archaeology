<?php

namespace NebuMath\Standard\Series;

use NebuMath\Standard\Series\Base\Series;
use NebuMath\Standard\Series\Base\Sigma;
use NebuMath\Facades\Operation;


class Taylor extends Series {
    public static function calculate(callable $f_derivative, float $x, int $terms = 10): float {

        return Sigma::sum(function($n) use ($f_derivative, $x) {
            return ($f_derivative($n) * Operation::pow($x, $n)) / Operation::factorial($n);
        }, 0, $terms);
    }
}