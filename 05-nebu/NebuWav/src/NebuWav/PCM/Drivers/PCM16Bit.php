<?php

namespace NebuWav\PCM\Drivers;

use NebuMath\Facades\Operation;
use NebuMath\Helpers\RoundingHelper;
use NebuMath\Standard\Analysis\Comparisons\Clamp;
use NebuMath\Standard\NumericOperations\Rounding\Round;
use NebuWav\PCM\Drivers\Interface\PCMEncoderInterface;

class PCM16Bit implements PCMEncoderInterface
{
    public function encode(float $value): int{
        $value = Clamp::clamp($value, -1, 1);
        return RoundingHelper::toInt(Round::round(Operation::multiply($value, 32767)));
    }
    public function decode(int $byte): float{
        $byte = Clamp::clamp($byte, -32768, 32767);
        return Operation::divide($byte, 32767);
    }
}