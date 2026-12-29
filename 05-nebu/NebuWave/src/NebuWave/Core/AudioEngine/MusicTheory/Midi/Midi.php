<?php

namespace NebuWave\Core\AudioEngine\MusicTheory\Midi;

class Midi
{
    public array $data;
    public function __construct(array $data){
        $this->data = $data;
    }
}