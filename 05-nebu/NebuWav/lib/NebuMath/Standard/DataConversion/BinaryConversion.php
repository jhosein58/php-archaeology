<?php

namespace NebuMath\Standard\DataConversion;

class BinaryConversion
{
    public static function toSignedInt24(string $data): int{
        $sample = unpack('C3', $data);
        $int24 = ($sample[3] << 16) | ($sample[2] << 8) | $sample[1];
        if ($int24 & 0x800000) {
            $int24 -= 0x1000000;
        }
        return $int24;
    }
}