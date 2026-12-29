<?php

namespace NebuWav\PCM\Drivers;
use NebuMath\Facades\Operation;
use NebuMath\Helpers\RoundingHelper;
use NebuMath\Standard\Analysis\Comparisons\Clamp;
use NebuMath\Standard\NumericOperations\Rounding\Round;
use NebuWav\PCM\Drivers\Interface\PCMEncoderInterface;

class PCM24Bit implements PCMEncoderInterface
{
    public function encode(float $value): int{
        $value = Clamp::clamp($value, -1, 1);
        return RoundingHelper::toInt(Round::round(Operation::multiply($value, 8388607)));
    }
    public function decode(int $byte): float{
        $byte = Clamp::clamp($byte, -8388608, 8388607);
        return Operation::divide($byte, 8388607);
    }
}