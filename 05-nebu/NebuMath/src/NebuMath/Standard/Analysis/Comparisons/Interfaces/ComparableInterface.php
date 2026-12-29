<?php

namespace NebuMath\Standard\Analysis\Comparisons\Interfaces;

interface ComparableInterface
{
    public function compare(int|float $a, int|float $b);
}