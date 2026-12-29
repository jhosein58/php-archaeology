<?php

namespace NebuMath\Standard\ArithmeticOperations\Interfaces;

interface OperationInterface
{
    public static function operate(int|float $a, int|float $b): int|float|null;
}