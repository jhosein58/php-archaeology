<?php

namespace NebuMath\Standard\Numbers;

use NebuMath\Standard\Numbers\Interface\NumberInterface;

class NaN implements NumberInterface
{
    public function __construct()
    {
    }
    public function isNaN(): bool
    {
        return true;
    }
    public function __call(string $name, array $arguments)
    {
        var_dump($name, $arguments);
        return $this;
    }
    public function __toString(): string {
        return "NaN";
    }
}