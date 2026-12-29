<?php

namespace NebuMath\Standard\Series\Base;

abstract class Series
{
    abstract public static function calculate(callable $f_derivative, float $x, int $terms = 10): float;
}