<?php

namespace NebuWav\PCM\Drivers;

use NebuWav\PCM\Drivers\Interface\PCMEncoderInterface;
use NebuMath\Standard\Analysis\Comparisons\Clamp;
use NebuMath\Helpers\RoundingHelper;
use NebuMath\Standard\NumericOperations\Rounding\Round;
use NebuMath\Facades\Operation;
class PCM8Bit implements PCMEncoderInterface
{
    public function encode(float $value): int{
        $value = Clamp::clamp($value, -1, 1);
        return RoundingHelper::toInt(Round::round(Operation::multiply(Operation::add($value, 1), 127.5)));
    }
    public function decode(int $byte): float{
        $byte = Clamp::clamp($byte, 0, 255);
        return Operation::subtract(Operation::divide($byte, 127.5), 1);
    }
}