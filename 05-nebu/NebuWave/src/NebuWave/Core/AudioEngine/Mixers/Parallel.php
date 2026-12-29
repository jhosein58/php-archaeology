<?php

namespace NebuWave\Core\AudioEngine\Mixers;

use NebuWave\Core\AudioEngine\SignalProcessing\PcmMixer;
use NebuWave\Core\PCM\PCM;

class Parallel
{
    public static function contain(array $data): PCM{
        $pcmData = [];
        foreach ($data as $item) {
            $pcmData = PcmMixer::mix($pcmData, $item->data);
        }
        return new PCM($pcmData);
    }
}