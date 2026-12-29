<?php

namespace NebuWave\Core\PCM\Process;

use NebuMath\Standard\Analysis\Comparisons\Clamp;

class PcmNormalize
{
    public static function limitRange(float $value): float{
        return Clamp::clamp($value, -1, 1);
    }
    public static function limitRangeAll(array $values): array{
        $result = [];
        foreach ($values as $value) {
            $result[] = self::limitRange($value);
        }
        return $result;
    }
}