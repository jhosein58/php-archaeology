<?php

namespace NebuWave\Core\AudioEngine\ValueSource\Envelope;

use NebuWave\Core\Config\ApplicationConfig;

class AdsrEnv
{
    private int $sampleRate;
    private int $pos = 0;
    public function __construct(array $attack, array $decay, array $sustain, array $release)
    {
        $this->sampleRate = ApplicationConfig::$defaultHeader['sampleRate'];
    }
    public function reset(){

    }
    public function get(){

    }
}