<?php

namespace NebuWave\Core\AudioEngine\SignalProcessing;

use NebuMath\Standard\Analysis\Comparisons\MinMax;
use NebuUtil\Support\Facades\Arr;
use NebuWave\Core\Config\ApplicationConfig;
use NebuWave\Core\PCM\Process\PcmNormalize;

class PcmMixer
{
    public static function mix(array $a, array $b): array{
        $maxLength = MinMax::max(Arr::len($a), Arr::len($b));
        $maxChannels = ApplicationConfig::$defaultHeader['numChannels'];

        $outPcm = [];
        $outChannels = [];

        for ($i = 0; $i < $maxLength; $i++) {
            for ($j = 0; $j < $maxChannels; $j++) {
                $outChannels[] = PcmNormalize::limitRange((($a[$i][$j] ?? 0) + ($b[$i][$j] ?? 0)) / $maxChannels);
            }
            $outPcm[] = $outChannels;
            $outChannels = [];
        }

        return $outPcm;
    }
}