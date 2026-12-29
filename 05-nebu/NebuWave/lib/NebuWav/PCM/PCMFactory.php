<?php

namespace NebuWav\PCM;

use NebuWav\PCM\Drivers\Interface\PCMEncoderInterface;
use NebuWav\PCM\Drivers\PCM16Bit;
use NebuWav\PCM\Drivers\PCM24Bit;
use NebuWav\PCM\Drivers\PCM32Bit;
use NebuWav\PCM\Drivers\PCM8Bit;

class PCMFactory
{
    public static function create(int $bitDepth): ?PCMEncoderInterface{
        return match ($bitDepth) {
            8 => new PCM8Bit(),
            16 => new PCM16Bit(),
            24 => new PCM24Bit(),
            32 => new PCM32Bit(),
            default => null,
        };
    }
}