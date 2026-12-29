<?php

namespace NebuMath\Helpers;

use http\Exception\InvalidArgumentException;

class MathHelper
{
    public static function reducePairs(callable $operation, ...$args): int|float
    {
        if (empty($args)) {
            throw new InvalidArgumentException("MathHelper requires at least one argument");
        }
        $result = array_shift($args);
        foreach ($args as $arg) {
            $result = $operation($result, $arg);
        }
        return $result;
    }
}