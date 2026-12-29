<?php

namespace NebuWav\PCM\Drivers;
use NebuMath\Standard\Analysis\Comparisons\Clamp;

class PCM32Bit
{
    public function encode(float $value): float{
        return Clamp::clamp($value, -1, 1);
    }
    public function decode(float $value): float{
        return Clamp::clamp($value, -1, 1);
    }
}