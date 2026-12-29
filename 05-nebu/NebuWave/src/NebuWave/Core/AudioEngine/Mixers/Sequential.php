<?php

namespace NebuWave\Core\AudioEngine\Mixers;

use NebuWave\Core\PCM\PCM;

class Sequential
{
    public static function contain(array $data): PCM{
        $pcm = new PCM();
        $channels = [];
        foreach ($data as $value) {
            foreach ($value->data as $n) {
                foreach ($n as $s){
                    $channels[] = $s;
                }
                $pcm->add(...$channels);
                $channels = [];
            }
        }
        return $pcm;
    }
}